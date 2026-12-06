<?php

use App\CfHipotesis;
use App\MesinInferensi;
use App\SimulasiCertaintyFactor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

$daftarPasienContoh = function (Request $request) {
    return collect([
        ['kode' => 'DEMO-001', 'usia' => 58, 'riwayat' => 'Diabetes melitus · Hipertensi', 'egfr' => 52, 'acr' => 85, 'tanggal_egfr' => '10/11/2026', 'tanggal_acr' => '10/11/2026', 'ada_riwayat_sebelumnya' => false],
        ['kode' => 'DEMO-002', 'usia' => 46, 'riwayat' => 'Diabetes melitus', 'egfr' => 92, 'acr' => null, 'tanggal_egfr' => '11/11/2026', 'tanggal_acr' => null, 'ada_riwayat_sebelumnya' => false],
        ['kode' => 'DEMO-003', 'usia' => 63, 'riwayat' => 'Hipertensi', 'egfr' => 68, 'acr' => 18, 'tanggal_egfr' => '12/11/2026', 'tanggal_acr' => '12/11/2026', 'ada_riwayat_sebelumnya' => false],
    ])->concat($request->session()->get('pasien_contoh', []));
};

Route::get('/', function (Request $request, MesinInferensi $mesin) use ($daftarPasienContoh) {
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

    $pasien = $daftarPasienContoh($request)
        ->filter(fn ($pasien) => ($cari === '' || str_contains(strtolower($pasien['kode']), strtolower($cari)))
        && ($status !== 'belum-lengkap' || $pasien['egfr'] === null || $pasien['acr'] === null)
        )->map(function (array $item) use ($mesin): array {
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
        'tanggal_egfr' => ['nullable', 'required_with:egfr', Rule::prohibitedIf(fn () => blank($request->input('egfr'))), 'date_format:Y-m-d', 'before_or_equal:today'],
        'acr' => ['nullable', 'numeric', 'between:0,1000000'],
        'tanggal_acr' => ['nullable', 'required_with:acr', Rule::prohibitedIf(fn () => blank($request->input('acr'))), 'date_format:Y-m-d', 'before_or_equal:today'],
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

    $pasien = $request->session()->get('pasien_contoh', []);
    $batas = config('session.driver') === 'cookie' ? 3 : 20;
    if (count($pasien) >= $batas) {
        throw ValidationException::withMessages(['batas' => "Maksimal {$batas} pasien contoh per sesi."]);
    }
    $riwayat = [
        'diabetes' => 'Diabetes melitus',
        'hipertensi' => 'Hipertensi',
        'keduanya' => 'Diabetes melitus · Hipertensi',
    ];
    $pasien[] = [
        'kode' => 'DEMO-'.str_pad((string) (count($pasien) + 4), 3, '0', STR_PAD_LEFT),
        'usia' => (int) $data['usia'],
        'riwayat' => $riwayat[$data['riwayat']],
        'egfr' => isset($data['egfr']) ? (float) $data['egfr'] : null,
        'acr' => isset($data['acr']) ? (float) $data['acr'] : null,
        'tanggal_egfr' => isset($data['tanggal_egfr']) ? Carbon::createFromFormat('Y-m-d', $data['tanggal_egfr'])->format('d/m/Y') : null,
        'tanggal_acr' => isset($data['tanggal_acr']) ? Carbon::createFromFormat('Y-m-d', $data['tanggal_acr'])->format('d/m/Y') : null,
        'ada_riwayat_sebelumnya' => false,
    ];
    $request->session()->put('pasien_contoh', $pasien);

    return redirect()->route('pasien.index')->with('pesan', 'Pasien contoh ditambahkan ke sesi ini.');
})->name('pasien.store');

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

Route::get('/simulasi-cf', function (Request $request) use ($daftarPasienContoh) {
    return view('simulasi-cf', [
        'pasien' => $daftarPasienContoh($request),
        'kriteria' => config('simulasi_cf.kriteria'),
        'pilihan' => config('simulasi_cf.pilihan'),
        'kodeDipilih' => $request->query('pasien', ''),
    ]);
})->name('simulasi.form');

Route::post('/simulasi-cf', function (Request $request) use ($daftarPasienContoh) {
    $pasien = $daftarPasienContoh($request);
    $kriteria = config('simulasi_cf.kriteria');
    $pilihan = config('simulasi_cf.pilihan');
    $rules = [
        'kode' => ['required', 'string', Rule::in($pasien->pluck('kode')->all())],
        'jawaban' => ['required', 'array:'.implode(',', array_keys($kriteria))],
    ];
    foreach ($kriteria as $kode => $item) {
        $rules['jawaban.'.$kode] = ['required', 'string', Rule::in(array_keys($pilihan))];
    }
    $data = $request->validate($rules, [
        'kode.required' => 'Pilih pasien contoh.',
        'kode.in' => 'Pasien contoh tidak ditemukan dalam sesi ini.',
        'jawaban.required' => 'Isi jawaban kuesioner.',
        'jawaban.array' => 'Daftar jawaban tidak valid.',
        'jawaban.*.required' => 'Lengkapi semua pilihan kuesioner.',
        'jawaban.*.in' => 'Ada pilihan kuesioner yang tidak valid.',
    ]);
    $pasienDipilih = $pasien->firstWhere('kode', $data['kode']);
    $request->session()->put('simulasi_cf_terakhir', [
        'kode' => $pasienDipilih['kode'],
        'jawaban' => $data['jawaban'],
    ]);

    return redirect()->route('simulasi.hasil');
})->name('simulasi.hitung');

Route::get('/simulasi-cf/hasil', function (Request $request, SimulasiCertaintyFactor $mesin, MesinInferensi $mesinForward) use ($daftarPasienContoh) {
    $simulasi = $request->session()->get('simulasi_cf_terakhir');
    $pasien = $simulasi === null ? null : $daftarPasienContoh($request)->firstWhere('kode', $simulasi['kode'] ?? null);
    if ($pasien === null) {
        return redirect()->route('simulasi.form')->with('pesan', 'Isi kuesioner contoh untuk melihat hasil simulasi.');
    }
    $simulasi['pasien'] = $pasien;
    $simulasi['hasil'] = $mesin->hitung(config('simulasi_cf.kriteria'), config('simulasi_cf.pilihan'), $simulasi['jawaban']);
    $simulasi['jejak_forward'] = $mesinForward->jalankan($pasien);

    return view('hasil-cf', [
        'simulasi' => $simulasi,
        'kriteria' => config('simulasi_cf.kriteria'),
        'pilihan' => config('simulasi_cf.pilihan'),
    ]);
})->name('simulasi.hasil');
