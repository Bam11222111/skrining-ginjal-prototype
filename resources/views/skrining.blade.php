<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Daftar pasien · Skrining Ginjal</title>
    <link rel="stylesheet" href="{{ asset('skrining.css') }}">
</head>
<body>
<a class="lewati" href="#utama">Lewati ke isi utama</a>
<header><a class="merek" href="/">SG <span>Skrining Ginjal<small>Pendamping tinjauan klinis</small></span></a><span class="label">Prototipe penelitian</span></header>
<main id="utama">
    <aside class="peringatan"><strong>Data fiktif · Bukan untuk pelayanan pasien.</strong> Tidak menetapkan diagnosis, tingkat risiko, atau terapi. Aturan klinis belum divalidasi dokter.</aside>
    <section class="judul"><div><p class="keterangan">RUANG TINJAUAN / PASIEN</p><h1>Informasi utuh.<br>Tinjauan lebih terarah.</h1><p>Ringkasan pemeriksaan ginjal pada pasien diabetes melitus dan hipertensi.</p></div><a class="tautan" href="{{ route('simulasi.form') }}">Buka simulasi Certainty Factor →</a></section>
    <details class="tambah-pasien" @if($errors->any()) open @endif>
        <summary><span><strong>Tambah pasien contoh</strong><small>Masukkan data fiktif untuk mencoba skrining</small></span><span class="buka">Buka formulir</span></summary>
        <form method="post" action="{{ route('pasien.store') }}" class="form-pasien">
            @csrf
            <p><strong>Hanya data fiktif.</strong> Data disimpan sementara dalam sesi peramban dan dapat hilang saat sesi berakhir. Maksimal {{ config('session.driver') === 'cookie' ? 3 : 20 }} pasien tambahan. Jangan masukkan data pasien nyata.</p>
            @if($errors->any())<div role="alert" class="peringatan"><strong>Periksa masukan berikut:</strong><ul>@foreach($errors->all() as $pesan)<li>{{ $pesan }}</li>@endforeach</ul></div>@endif
            <div class="form-grid">
                <div><label for="usia">Usia pasien contoh (tahun) *</label><input id="usia" name="usia" type="number" min="0" max="130" step="1" value="{{ old('usia') }}" required></div>
                <div><label for="riwayat">Riwayat *</label><select id="riwayat" name="riwayat" required><option value="">Pilih riwayat</option><option value="diabetes" @selected(old('riwayat') === 'diabetes')>Diabetes melitus</option><option value="hipertensi" @selected(old('riwayat') === 'hipertensi')>Hipertensi</option><option value="keduanya" @selected(old('riwayat') === 'keduanya')>Diabetes melitus dan hipertensi</option></select></div>
            </div>
            <h3>Hasil pemeriksaan contoh</h3>
            <p>Jika hasil belum tersedia, kosongkan nilai dan tanggalnya. Masukkan tanggal pengambilan untuk setiap hasil yang diisi.</p>
            <div class="form-grid">
                <div><label for="egfr">eGFR (mL/menit/1,73 m²)</label><input id="egfr" name="egfr" type="number" min="0" max="1000000" step="any" value="{{ old('egfr') }}" inputmode="decimal"></div>
                <div><label for="tanggal_egfr">Tanggal pemeriksaan eGFR</label><input id="tanggal_egfr" name="tanggal_egfr" type="date" max="{{ now()->format('Y-m-d') }}" value="{{ old('tanggal_egfr') }}"></div>
                <div><label for="acr">ACR urine (mg/g)</label><input id="acr" name="acr" type="number" min="0" max="1000000" step="any" value="{{ old('acr') }}" inputmode="decimal"></div>
                <div><label for="tanggal_acr">Tanggal pemeriksaan ACR urine</label><input id="tanggal_acr" name="tanggal_acr" type="date" max="{{ now()->format('Y-m-d') }}" value="{{ old('tanggal_acr') }}"></div>
            </div>
            <p><small>* Wajib diisi. Kode contoh dibuat otomatis.</small></p>
            <button type="submit">Tambah pasien contoh</button>
        </form>
    </details>
    @if(session('pesan'))<div role="status" class="pemberitahuan">{{ session('pesan') }}</div>@endif
    <section aria-labelledby="daftar"><div class="kepala"><div><h2 id="daftar">Daftar pasien contoh</h2><p>{{ count($pasien) }} pasien ditampilkan · buka baris untuk melihat ringkasan</p></div><span class="label">Aturan contoh · belum divalidasi</span></div>
    <form method="get" action="/" class="pencarian">
        <div><label for="cari">Cari kode pasien</label><input id="cari" name="cari" value="{{ $cari }}" maxlength="40" placeholder="Contoh: DEMO-001"></div>
        <div><label for="status">Ketersediaan hasil</label><select id="status" name="status"><option value="">Semua pasien</option><option value="belum-lengkap" @selected($status === 'belum-lengkap')>Hasil belum lengkap</option></select></div>
        <button type="submit">Tampilkan</button><a href="/">Atur ulang</a>
    </form>
    <div class="daftar">
    @forelse($pasien as $item)
        <details>
            <summary><span><strong>{{ $item['kode'] }}</strong><small>{{ $item['usia'] }} tahun · {{ $item['riwayat'] }}</small></span><span class="status">{{ $item['egfr'] === null || $item['acr'] === null ? 'Hasil belum lengkap' : 'Kedua hasil tersedia' }}</span><span class="buka">Lihat ringkasan</span></summary>
            <div class="ringkasan"><div class="hasil"><div><h3>eGFR</h3><p class="angka">{{ $item['egfr'] ?? '—' }}</p><p>{{ $item['egfr'] === null ? 'Belum tersedia' : 'mL/menit/1,73 m²' }}</p><small>Perkiraan laju filtrasi glomerulus</small><small>Tanggal: {{ $item['tanggal_egfr'] ?? 'Belum tersedia' }}</small></div><div><h3>ACR urine</h3><p class="angka">{{ $item['acr'] ?? '—' }}</p><p>{{ $item['acr'] === null ? 'Belum tersedia' : 'mg/g' }}</p><small>Rasio albumin terhadap kreatinin urine</small><small>Tanggal: {{ $item['tanggal_acr'] ?? 'Belum tersedia' }}</small></div></div>
            <div class="catatan"><h3>Jejak aturan contoh · forward chaining</h3><p>Aturan berikut cocok dengan data fiktif. Ketersediaan hasil tidak memastikan fungsi ginjal normal; data yang belum lengkap tidak berarti risiko rendah.</p>
                <ol class="jejak">
                    @foreach ($item['jejak'] as $langkah)
                        <li><strong>{{ $langkah['kode'] }}</strong> · Jika {{ implode(' dan ', $langkah['kondisi']) }}, maka <strong>{{ $langkah['hasil'] }}</strong>.</li>
                    @endforeach
                </ol>
                <p>Perlu tinjauan dokter. Penilaian dokter dan penyimpanan klinis belum diaktifkan.</p><a href="{{ route('simulasi.form', ['pasien' => $item['kode']]) }}">Isi kuesioner simulasi untuk {{ $item['kode'] }}</a>
            </div></div>
        </details>
    @empty
        <div class="kosong"><h3>Pasien contoh tidak ditemukan</h3><p>Periksa kode pasien atau hapus penyaring.</p><a href="/">Tampilkan semua pasien</a></div>
    @endforelse
    </div></section>
    <section id="panduan" class="panduan"><div><p class="keterangan">BATAS PENGGUNAAN</p><h2>Skrining bukan diagnosis.</h2><p>PGK memerlukan bukti kelainan struktur atau fungsi ginjal yang berlangsung setidaknya 3 bulan dan berdampak pada kesehatan. Satu hasil abnormal tidak cukup untuk memastikan PGK.</p></div><div><h3>Bahan diskusi dengan dokter</h3><ul><li>Apakah ringkasan ini sesuai alur kerja klinik?</li><li>Apakah eGFR dan ACR tersedia dalam pencatatan rutin?</li><li>Siapa yang memasukkan dan meninjau hasil?</li></ul><a href="https://kdigo.org/guidelines/ckd-evaluation-and-management/" rel="noreferrer">Rujukan: pedoman PGK KDIGO</a></div></section>
</main><footer>Skrining Ginjal · Prototipe penelitian <span>Seluruh pasien dan hasil pada halaman ini fiktif.</span></footer>
</body>
</html>
