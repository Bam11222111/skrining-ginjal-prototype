<?php

return [
    'pilihan' => [
        'tidak_tahu' => ['label' => 'Tidak tahu', 'nilai' => null],
        'tidak' => ['label' => 'Tidak', 'nilai' => 0.0],
        'sedikit_yakin' => ['label' => 'Sedikit yakin', 'nilai' => 0.4],
        'cukup_yakin' => ['label' => 'Cukup yakin', 'nilai' => 0.6],
        'yakin' => ['label' => 'Yakin', 'nilai' => 0.8],
        'sangat_yakin' => ['label' => 'Sangat yakin', 'nilai' => 1.0],
    ],
    'kriteria' => [
        'F01' => ['kelompok' => 'Faktor risiko', 'uraian' => 'Gula darah tidak terkontrol menurut penilaian dokter', 'bobot' => 0.8],
        'F02' => ['kelompok' => 'Faktor risiko', 'uraian' => 'Tekanan darah tidak terkontrol menurut penilaian dokter', 'bobot' => 0.8],
        'F03' => ['kelompok' => 'Faktor risiko', 'uraian' => 'Penggunaan obat jangka panjang yang berpotensi toksik bagi ginjal', 'bobot' => 0.6],
        'F04' => ['kelompok' => 'Faktor risiko', 'uraian' => 'Riwayat keluarga atau faktor genetik penyakit ginjal', 'bobot' => 0.6],
        'F05' => ['kelompok' => 'Faktor risiko', 'uraian' => 'Penyakit penyerta atau penyakit dasar lain', 'bobot' => 0.4],
        'G01' => ['kelompok' => 'Gejala', 'uraian' => 'Bengkak pada kedua kaki', 'bobot' => 0.6],
        'G02' => ['kelompok' => 'Gejala', 'uraian' => 'Mudah lelah', 'bobot' => 0.4],
        'G03' => ['kelompok' => 'Gejala', 'uraian' => 'Urine berbusa', 'bobot' => 0.8],
        'G04' => ['kelompok' => 'Gejala', 'uraian' => 'Jumlah urine berkurang atau frekuensi buang air kecil berubah', 'bobot' => 0.8],
        'G05' => ['kelompok' => 'Gejala', 'uraian' => 'Mual dan muntah yang tidak membaik dengan obat lambung', 'bobot' => 0.6],
        'G06' => ['kelompok' => 'Gejala', 'uraian' => 'Sesak napas', 'bobot' => 0.6],
        'P01' => ['kelompok' => 'Hasil pemeriksaan', 'uraian' => 'Protein ditemukan dalam urine', 'bobot' => 0.8],
        'P02' => ['kelompok' => 'Hasil pemeriksaan', 'uraian' => 'Ureum dan/atau kreatinin meningkat menurut penilaian dokter', 'bobot' => 0.8],
        'P03' => ['kelompok' => 'Hasil pemeriksaan', 'uraian' => 'eGFR kurang dari 60 mL/menit/1,73 m²', 'bobot' => 0.9],
        'P04' => ['kelompok' => 'Hasil pemeriksaan', 'uraian' => 'Hemoglobin rendah tanpa sebab lain menurut penilaian dokter', 'bobot' => 0.5],
        'P05' => ['kelompok' => 'Hasil pemeriksaan', 'uraian' => 'Tanda penyakit ginjal kronis pada USG menurut penilaian dokter', 'bobot' => 0.8],
    ],
];
