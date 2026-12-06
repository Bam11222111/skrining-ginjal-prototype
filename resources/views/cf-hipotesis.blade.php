<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Tinjauan CF per hipotesis · Skrining Ginjal</title>
    <link rel="stylesheet" href="{{ asset('skrining.css') }}">
    <link rel="stylesheet" href="{{ asset('cetak.css') }}" media="print">
</head>
<body>
<a class="lewati" href="#utama">Lewati ke isi utama</a>
<header><a class="merek" href="{{ route('pasien.index') }}">SG <span>Skrining Ginjal<small>Pendamping tinjauan klinis</small></span></a><span class="label">Prototipe penelitian</span></header>
<main id="utama">
    <p class="jangan-cetak"><a href="{{ route('simulasi.form') }}">Kembali ke simulasi PGK contoh (terpisah)</a></p>
    <section class="judul judul-simulasi"><div><p class="keterangan">DRAF / {{ $basis['versi'] }}</p><h1>Tinjauan CF per hipotesis</h1><p>Matriks H01–H04 dan B01–B15 dari lembar tinjauan dokter.</p></div></section>
    <aside class="peringatan"><strong>Data fiktif saja. Bukan diagnosis atau penilaian risiko.</strong> Bobot dan arah bukti kosong, aturan belum disetujui. Semua hipotesis tetap belum dapat dihitung. Hipotesis dapat bersamaan; tidak ada peringkat atau pemenang.</aside>
    <p>Pertanyaan dimuat dari pemetaan tiap hipotesis. Semua pertanyaan tetap tersedia: percabangan klinis belum ditetapkan dokter. Jawaban tidak otomatis berarti bukti pendukung atau penentang. Untuk pertanyaan terbuka atau majemuk, pilih informasi tersedia atau belum diketahui; jangan memaksakan jawaban ya/tidak.</p>
    <p>Pemeriksaan tidak wajib dilakukan untuk mengisi draf ini. Jangan menebak kesimpulan dokter. Data tidak disimpan; cetak hasil untuk menyimpan salinan.</p>
    @if($hasil !== null)
        <section aria-labelledby="hasil-hipotesis">
            <h2 id="hasil-hipotesis">Hasil tinjauan per hipotesis</h2>
            <p class="jangan-cetak"><button type="button" onclick="window.print()">Cetak / Simpan PDF</button></p>
            @foreach($hasil as $kode => $item)
                <section class="jejak-simulasi" aria-labelledby="hasil-{{ $kode }}">
                    <h3 id="hasil-{{ $kode }}">{{ $kode }} · {{ $item['nama'] }}</h3>
                    <p><strong>{{ $item['status'] }}</strong> · Nilai CF: belum tersedia (bukan nol).</p>
                    <p>{{ $item['alasan'] }}</p>
                    <p>Bobot kosong: {{ implode(', ', $item['bobot_kosong']) ?: 'Tidak ada' }}.</p>
                    @foreach($item['jejak'] as $id => $bukti)
                        <div class="langkah-cf"><h4>{{ $id }} · {{ $bukti['pertanyaan'] }}</h4>
                            <p>Sumber: {{ $bukti['sumber'] }}</p>
                            <p>Jawaban: {{ $basis['pilihan'][$bukti['jawaban']] }}. Arah: belum ditetapkan. Bobot: {{ $bukti['bobot'] ?? 'Kosong' }}. Kontribusi: belum dihitung.</p>
                            <p>Alasan ditampilkan: pemetaan {{ $id }} ke {{ $kode }} pada matriks draf; bukan aturan klinis yang terpicu.</p>
                        </div>
                    @endforeach
                </section>
            @endforeach
        </section>
    @endif
    <form method="post" action="{{ route('hipotesis.tinjau') }}" class="kuesioner jangan-cetak">
        @csrf
        @if($errors->any())<div role="alert" class="peringatan"><strong>Periksa jawaban:</strong><ul>@foreach($errors->all() as $pesan)<li>{{ $pesan }}</li>@endforeach</ul></div>@endif
        @foreach($basis['hipotesis'] as $kode => $nama)
            <fieldset class="kelompok-pertanyaan"><legend>{{ $kode }} · {{ $nama }}</legend>
                @foreach($basis['bukti'] as $id => $bukti)
                    @if($bukti['hipotesis'] === $kode)
                        <div class="pertanyaan">
                            <label for="bukti-{{ $id }}">{{ $id }} · {{ $bukti['pertanyaan'] }}</label>
                            <p id="sumber-{{ $id }}">Sumber: {{ $bukti['sumber'] }}. Arah dan bobot: kosong.</p>
                            <select id="bukti-{{ $id }}" name="jawaban[{{ $id }}]" aria-describedby="sumber-{{ $id }}" required>
                                @foreach($basis['pilihan'] as $nilai => $label)<option value="{{ $nilai }}" @selected(old('jawaban.'.$id, $jawaban[$id] ?? 'belum_diketahui') === $nilai)>{{ $label }}</option>@endforeach
                            </select>
                        </div>
                    @endif
                @endforeach
            </fieldset>
        @endforeach
        <button type="submit">Tinjau tiap hipotesis</button>
    </form>
</main>
<footer>Skrining Ginjal · Draf penelitian <span>Bukan dokumen medis.</span></footer>
</body>
</html>
