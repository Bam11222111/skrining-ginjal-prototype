<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Kuesioner contoh · Skrining Ginjal</title>
    <link rel="stylesheet" href="{{ asset('skrining.css') }}">
</head>
<body>
<a class="lewati" href="#utama">Lewati ke isi utama</a>
<header><a class="merek" href="{{ route('pasien.index') }}">SG <span>Skrining Ginjal<small>Pendamping tinjauan klinis</small></span></a><span class="label">Prototipe penelitian</span></header>
<main id="utama">
    <a href="{{ route('pasien.index') }}">← Kembali ke daftar pasien</a>
    <section class="judul judul-simulasi"><div><p class="keterangan">SIMULASI / KUESIONER</p><h1>Kuesioner contoh</h1><p>Faktor risiko, gejala, dan pemeriksaan dari rancangan laporan penelitian.</p></div></section>
    <aside class="peringatan"><strong>Hanya untuk data fiktif · Bukan penilaian klinis.</strong> Bobot berasal dari rancangan awal penulis dan belum divalidasi dokter. Hasil perhitungan bukan probabilitas penyakit, diagnosis, atau tingkat risiko.</aside>
    <p><a href="{{ route('hipotesis.form') }}">Tinjauan CF dinamis per hipotesis — draf dengan bobot kosong</a></p>
    @include('penyakit-laporan')
    @if(session('pesan'))<div role="status" class="pemberitahuan">{{ session('pesan') }}</div>@endif
    <form method="post" action="{{ route('simulasi.hitung') }}" class="kuesioner">
        @csrf
        @if($errors->any())<div role="alert" class="peringatan"><strong>Periksa masukan berikut:</strong><ul>@foreach($errors->all() as $pesan)<li>{{ $pesan }}</li>@endforeach</ul></div>@endif
        <section class="pilih-pasien"><h2>Pasien contoh</h2><p>Pilih data fiktif dari daftar. Jawaban kuesioner diisi terpisah dan belum diperbarui otomatis dari hasil laboratorium.</p>
            <label for="kode">Kode pasien contoh</label><select id="kode" name="kode" required><option value="">Pilih pasien contoh</option>@foreach($pasien as $item)<option value="{{ $item['kode'] }}" @selected(old('kode', $kodeDipilih) === $item['kode'])>{{ $item['kode'] }} · {{ $item['usia'] }} tahun · {{ $item['riwayat'] }}</option>@endforeach</select>
        </section>
        <p class="petunjuk">Pilih tingkat keyakinan untuk setiap pernyataan. Pilih <strong>Tidak tahu</strong> bila informasinya belum tersedia. Pemeriksaan dan kesimpulan dokter tidak boleh ditebak dari gejala.</p>
        @foreach(['Faktor risiko', 'Gejala', 'Hasil pemeriksaan'] as $kelompok)
            <fieldset class="kelompok-pertanyaan">
                <legend>{{ $kelompok }}</legend>
                @foreach($kriteria as $kode => $item)
                    @if($item['kelompok'] === $kelompok)
                        <div class="pertanyaan">
                            <label for="jawaban-{{ $kode }}"><span class="kode-kriteria">{{ $kode }}</span> {{ $item['uraian'] }}</label>
                            <select id="jawaban-{{ $kode }}" name="jawaban[{{ $kode }}]" required>
                                @foreach($pilihan as $nilai => $opsi)<option value="{{ $nilai }}" @selected(old('jawaban.'.$kode, 'tidak_tahu') === $nilai)>{{ $opsi['label'] }}</option>@endforeach
                            </select>
                        </div>
                    @endif
                @endforeach
            </fieldset>
        @endforeach
        <button type="submit">Lihat hasil simulasi</button>
        <p><small>Data dan hasil simulasi disimpan sementara dalam sesi ini. Jangan masukkan data pasien nyata.</small></p>
    </form>
</main>
<footer>Skrining Ginjal · Prototipe penelitian <span>Seluruh data yang dimasukkan harus fiktif.</span></footer>
</body>
</html>
