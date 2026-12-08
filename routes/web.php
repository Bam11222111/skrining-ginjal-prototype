<?php

use App\CfHipotesis;
use App\MesinInferensi;
use App\Models\Patient;
use App\SimulasiCertaintyFactor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/health/db', function (): JsonResponse {
    try {
        DB::select('SELECT 1 AS ok');
        $patientsCount = Patient::query()->count();

        return response()->json([
            'status' => 'ok',
            'driver' => DB::getDriverName(),
            'patients_count' => $patientsCount,
        ]);
    } catch (Throwable) {
        return response()->json([
            'status' => 'error',
        ], 503);
    }
})->name('health.db');

Route::get('/', function (Request $request, MesinInferensi $mesin) {
    $input = $request->validate([
        'cari' => ['nullable', 'string', 'max:40'],
        'status' => ['nullable', 'in:belum-lengkap'],
    ], [
        'cari.string' => 'Kode pasien harus berupa teks.',
        'cari.max' => 'Pencarian maksimal 40 karakter.',
        'status.in' => 'Pilihan penyaring tidak valid.',
    ]);
    $cari = trim($input['cari'] ?? '');
    $status = $input['status'] ?? '';

    $query = Patient::query()->orderBy('id');
    if ($cari !== '') {
        $escaped = addcslashes(strtolower($cari), '!%_');
        $query->whereRaw("LOWER(kode) LIKE ? ESCAPE '!'", ['%'.$escaped.'%']);
    }
    if ($status === 'belum-lengkap') {
        $query->where(function ($subQuery): void {
            $subQuery->whereNull('egfr')->orWhereNull('acr');
        });
    }

    $pasien = $query->get()->map(function (Patient $patient) use ($mesin): array {
        $item = $patient->toScreeningArray();
        $item['jejak'] = $mesin->jalankan($item);

        return $item;
    });

    return view('skrining', compact('pasien', 'cari', 'status'));
})->name('pasien.index');

Route::post('/pasien-contoh', function (Request $request) {
    $data = $request->validate([
        'usia' => ['required', 'integer', 'between:0,130'],
        'riwayat' => ['required', 'in:diabetes,hipertensi,keduanya'],
        'egfr' => ['nullable', 'numeric', 'between:0,1000000'],
        'tanggal_egfr' => ['nullable', 'required_with:egfr', Rule::prohibitedIf(fn (): bool => blank($request->input('egfr'))), 'date_format:Y-m-d', 'before_or_equal:today'],
        'acr' => ['nullable', 'numeric', 'between:0,1000000'],
        'tanggal_acr' => ['nullable', 'required_with:acr', Rule::prohibitedIf(fn (): bool => blank($request->input('acr'))), 'date_format:Y-m-d', 'before_or_equal:today'],
    ], [
        'usia.required' => 'Masukkan usia pasien contoh.',
        'usia.integer' => 'Usia harus berupa angka bulat.',
        'usia.between' => 'Usia harus antara 0 dan 130 tahun.',
        'riwayat.required' => 'Pilih riwayat pasien contoh.',
        'riwayat.in' => 'Pilihan riwayat tidak valid.',
        'egfr.numeric' => 'Nilai eGFR harus berupa angka.',
        'egfr.between' => 'Nilai eGFR harus antara 0 dan 1.000.000.',
        'acr.numeric' => 'Nilai ACR urine harus berupa angka.',
        'acr.between' => 'Nilai ACR urine harus antara 0 dan 1.000.000.',
        'tanggal_egfr.required_with' => 'Masukkan tanggal pemeriksaan eGFR.',
        'tanggal_acr.required_with' => 'Masukkan tanggal pemeriksaan ACR urine.',
        'tanggal_egfr.prohibited' => 'Hapus tanggal eGFR jika hasilnya belum tersedia.',
        'tanggal_acr.prohibited' => 'Hapus tanggal ACR jika hasilnya belum tersedia.',
        'tanggal_egfr.date_format' => 'Tanggal eGFR tidak valid.',
        'tanggal_acr.date_format' => 'Tanggal ACR tidak valid.',
        'tanggal_egfr.before_or_equal' => 'Tanggal eGFR tidak boleh di masa depan.',
        'tanggal_acr.before_or_equal' => 'Tanggal ACR tidak boleh di masa depan.',
    ]);

    Patient::createFromScreeningInput($data);

    return redirect()->route('pasien.index')->with('pesan', 'Pasien contoh disimpan ke basis data.');
})->middleware('throttle:30,1')->name('pasien.store');

Route::get('/cf-hipotesis', function () {
    return view('cf-hipotesis', ['basis' => config('cf_hipotesis'), 'hasil' => null, 'jawaban' => []]);
})->name('hipotesis.form');

Route::post('/cf-hipotesis', function (Request $request, CfHipotesis $mesin) {
    $data = $request->validate([
        'jawaban' => ['present', 'array'],
        'bobot' => ['prohibited'],
        'disetujui' => ['prohibited'],
    ], ['jawaban.array' => 'Daftar jawaban tidak valid.']);
    $hasil = $mesin->tinjau($data['jawaban']);

    return view('cf-hipotesis', [
        'basis' => config('cf_hipotesis'),
        'hasil' => $hasil,
        'jawaban' => $data['jawaban'],
    ]);
})->name('hipotesis.tinjau');

Route::get('/simulasi-cf', function (Request $request) {
    $pasien = Patient::query()
        ->orderBy('id')
        ->get()
        ->map(fn (Patient $patient): array => $patient->toScreeningArray());

    return view('simulasi-cf', [
        'pasien' => $pasien,
        'kriteria' => config('simulasi_cf.kriteria'),
        'pilihan' => config('simulasi_cf.pilihan'),
        'kodeDipilih' => $request->query('pasien', ''),
    ]);
})->name('simulasi.form');

Route::post('/simulasi-cf', function (Request $request) {
    $kriteria = config('simulasi_cf.kriteria');
    $pilihan = config('simulasi_cf.pilihan');
    $rules = [
        'kode' => ['required', 'string', Rule::exists('patients', 'kode')],
        'jawaban' => ['required', 'array:'.implode(',', array_keys($kriteria))],
    ];
    foreach ($kriteria as $kode => $item) {
        $rules['jawaban.'.$kode] = ['required', 'string', Rule::in(array_keys($pilihan))];
    }
    $data = $request->validate($rules, [
        'kode.required' => 'Pilih pasien contoh.',
        'kode.exists' => 'Pasien contoh tidak ditemukan di basis data.',
        'jawaban.required' => 'Isi jawaban kuesioner.',
        'jawaban.array' => 'Daftar jawaban tidak valid.',
        'jawaban.*.required' => 'Lengkapi semua pilihan kuesioner.',
        'jawaban.*.in' => 'Ada pilihan kuesioner yang tidak valid.',
    ]);
    $request->session()->put('simulasi_cf_terakhir', [
        'kode' => $data['kode'],
        'jawaban' => $data['jawaban'],
    ]);

    return redirect()->route('simulasi.hasil');
})->name('simulasi.hitung');

Route::get('/simulasi-cf/hasil', function (Request $request, SimulasiCertaintyFactor $mesin, MesinInferensi $mesinForward) {
    $simulasi = $request->session()->get('simulasi_cf_terakhir');
    $patient = $simulasi === null ? null : Patient::query()->where('kode', $simulasi['kode'] ?? null)->first();
    if ($patient === null) {
        return redirect()->route('simulasi.form')->with('pesan', 'Isi kuesioner contoh untuk melihat hasil simulasi.');
    }
    $pasien = $patient->toScreeningArray();
    $simulasi['pasien'] = $pasien;
    $simulasi['hasil'] = $mesin->hitung(config('simulasi_cf.kriteria'), config('simulasi_cf.pilihan'), $simulasi['jawaban']);
    $simulasi['jejak_forward'] = $mesinForward->jalankan($pasien);

    return view('hasil-cf', [
        'simulasi' => $simulasi,
        'kriteria' => config('simulasi_cf.kriteria'),
        'pilihan' => config('simulasi_cf.pilihan'),
    ]);
})->name('simulasi.hasil');
