<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Hasil simulasi · Skrining Ginjal</title>
    <link rel="stylesheet" href="{{ asset('skrining.css') }}">
    <link rel="stylesheet" href="{{ asset('cetak.css') }}" media="print">
</head>
<body>
<a class="lewati" href="#utama">Lewati ke isi utama</a>
<header><a class="merek" href="{{ route('pasien.index') }}">SG <span>Skrining Ginjal<small>Pendamping tinjauan klinis</small></span></a><span class="label">Prototipe penelitian</span></header>
<main id="utama">
    <a class="jangan-cetak" href="{{ route('simulasi.form', ['pasien' => $simulasi['pasien']['kode']]) }}">← Isi simulasi baru</a>
    <p class="jangan-cetak"><a href="{{ route('hipotesis.form') }}">Buka CF dinamis per hipotesis</a> · Bobot masih kosong; jawaban simulasi ini tidak dipindahkan otomatis.</p>
    <p class="jangan-cetak"><button type="button" onclick="window.print()">Cetak / Simpan PDF</button></p>
    <p><strong>Data fiktif · Hasil simulasi penelitian, bukan dokumen medis.</strong></p>
    <section class="judul judul-simulasi"><div><p class="keterangan">SIMULASI / HASIL</p><h1>Hasil perhitungan contoh</h1><p>{{ $simulasi['pasien']['kode'] }} · {{ $simulasi['pasien']['usia'] }} tahun · {{ $simulasi['pasien']['riwayat'] }}</p></div></section>
    <aside class="peringatan"><strong>Bukan diagnosis atau tingkat risiko.</strong> Bobot awal ditetapkan penulis laporan dan belum divalidasi dokter. Nilai CF bukan probabilitas penyakit dan tidak digunakan untuk menentukan tindakan.</aside>
    <details open><summary><span><strong>Hasil pemeriksaan dan jejak forward chaining</strong><small>Tinjau kelengkapan data pasien contoh</small></span><span class="buka">Lihat ringkasan</span></summary><div class="ringkasan">
        <p>eGFR: {{ $simulasi['pasien']['egfr'] ?? 'Belum tersedia' }}@if($simulasi['pasien']['egfr'] !== null) mL/menit/1,73 m² · {{ $simulasi['pasien']['tanggal_egfr'] }}@endif</p>
        <p>ACR urine: {{ $simulasi['pasien']['acr'] ?? 'Belum tersedia' }}@if($simulasi['pasien']['acr'] !== null) mg/g · {{ $simulasi['pasien']['tanggal_acr'] }}@endif</p>
        <p>Jawaban pemeriksaan pada kuesioner diisi terpisah dan belum otomatis dicocokkan dengan hasil di atas.</p>
        <ol>@foreach($simulasi['jejak_forward'] as $langkah)<li><strong>{{ $langkah['kode'] }}</strong> · Jika {{ implode(' dan ', $langkah['kondisi']) }}, maka {{ $langkah['hasil'] }}.</li>@endforeach</ol>
    </div></details>
    <section class="hasil-simulasi" aria-labelledby="nilai-cf">
        <p class="keterangan">CERTAINTY FACTOR · SIMULASI</p>
        <h2 id="nilai-cf">Nilai gabungan contoh · Hipotesis PGK</h2>
        @if($simulasi['hasil']['nilai'] === null)
            <p class="angka">Belum ada nilai</p><p>Tidak ada jawaban yang memberikan kontribusi positif. Ini tidak berarti risiko rendah atau tidak ada penyakit.</p>
        @else
            <p class="angka">{{ number_format($simulasi['hasil']['nilai'], 4, ',', '.') }}</p><p>Nilai ini hanya menggambarkan perhitungan matematika menggunakan bobot contoh yang belum divalidasi.</p>
        @endif
        <p><strong>{{ $simulasi['hasil']['belum_diketahui'] }} dari {{ count($kriteria) }} kriteria belum diketahui.</strong> Jawaban yang belum diketahui tidak dihitung; hasil yang menggunakan data tidak lengkap memiliki keterbatasan.</p>
    </section>
    <section class="jejak-simulasi" aria-labelledby="jejak-cf">
        <h2 id="jejak-cf">Jejak perhitungan</h2>
        <p>Kontribusi = bobot penulis × keyakinan jawaban. CF baru = CF sebelumnya + kontribusi × (1 − CF sebelumnya). Kontribusi positif pertama menjadi nilai awal.</p>
        <p>Bobot mengikuti Tabel 4.2 laporan REVISI2. Perhitungan memakai presisi penuh; angka pada jejak dibulatkan menjadi enam desimal dan hasil akhir empat desimal.</p>
        @forelse($simulasi['hasil']['jejak'] as $langkah)
            <div class="langkah-cf"><strong>{{ $langkah['kode'] }} · {{ $langkah['uraian'] }}</strong><p>{{ $langkah['jawaban'] }} · {{ number_format($langkah['bobot'], 1, ',', '.') }} × {{ number_format($langkah['keyakinan'], 1, ',', '.') }} = {{ number_format($langkah['kontribusi'], 4, ',', '.') }}</p>@if($langkah['sebelumnya'] === null)
                <p>Nilai awal = {{ number_format($langkah['kontribusi'], 6, ',', '.') }}</p>
            @else
                <p>Penggabungan: {{ number_format($langkah['sebelumnya'], 6, ',', '.') }} + {{ number_format($langkah['kontribusi'], 6, ',', '.') }} × (1 − {{ number_format($langkah['sebelumnya'], 6, ',', '.') }}) ≈ {{ number_format($langkah['gabungan'], 6, ',', '.') }}</p>
            @endif
            <small>Nilai gabungan setelah kriteria ini: {{ number_format($langkah['gabungan'], 4, ',', '.') }}</small></div>
        @empty
            <p>Belum ada kontribusi positif untuk ditampilkan.</p>
        @endforelse
    </section>
    <details open class="jawaban-cf"><summary><span><strong>Lihat semua jawaban</strong><small>Termasuk jawaban yang tidak dihitung</small></span><span class="buka">Lihat jawaban</span></summary><div class="ringkasan">
        @foreach($kriteria as $kode => $item)<p><strong>{{ $kode }}</strong> · {{ $item['uraian'] }}: {{ $pilihan[$simulasi['jawaban'][$kode]]['label'] }}</p>@endforeach
    </div></details>
    <p>Jawaban “Tidak” bernilai 0: tidak memberi dukungan positif, bukan bukti tidak sakit. Jawaban “Tidak tahu” tidak dihitung sebagai bukti.</p>
    @include('penyakit-laporan')
    <p class="jangan-cetak"><a href="{{ route('pasien.index') }}">Kembali ke daftar pasien</a></p>
</main>
<footer>Skrining Ginjal · Prototipe penelitian <span>Seluruh data yang dimasukkan harus fiktif.</span></footer>
<script>
    // ponytail: cetak memakai dialog peramban; gunakan pembangkit PDF jika perlu arsip server.
    let rincianTertutup = [];
    window.addEventListener('beforeprint', () => {
        rincianTertutup = [...document.querySelectorAll('details:not([open])')];
        rincianTertutup.forEach(rincian => rincian.open = true);
    });
    window.addEventListener('afterprint', () => {
        rincianTertutup.forEach(rincian => rincian.open = false);
        rincianTertutup = [];
    });
</script>
</body>
</html>
