<?php

return [
    'versi' => 'draf-1',
    'disetujui' => false,
    'metode' => null,
    'hipotesis' => [
        'H01' => 'Penyakit ginjal kronis (PGK)',
        'H02' => 'Penyakit ginjal diabetik / nefropati diabetik',
        'H03' => 'Penyakit ginjal terkait hipertensi / nefropati hipertensi',
        'H04' => 'Penyakit ginjal polikistik',
    ],
    'pilihan' => [
        'belum_diketahui' => 'Belum diketahui',
        'tidak_dilakukan' => 'Pemeriksaan tidak dilakukan',
        'tersedia' => 'Informasi tersedia untuk ditinjau (bukan jawaban positif)',
        'ya' => 'Ya — tercatat dalam informasi fiktif',
        'tidak' => 'Tidak — jawaban negatif diketahui',
    ],
    'bukti' => [
        'B01' => ['hipotesis' => 'H01', 'pertanyaan' => 'Apakah terdapat kelainan struktur atau fungsi ginjal yang relevan dan bukti berlangsung setidaknya 3 bulan? Bukti apa yang diterima?', 'sumber' => 'Riwayat laboratorium bertanggal, rekam medis, pencitraan, penilaian dokter', 'arah' => null, 'bobot' => null],
        'B02' => ['hipotesis' => 'H01', 'pertanyaan' => 'Apakah eGFR berulang menunjukkan kelainan? Apakah perubahan akut atau kondisi yang membatasi interpretasi sudah dipertimbangkan?', 'sumber' => 'eGFR, kreatinin serum, tanggal, metode perhitungan dan konteks klinis', 'arah' => null, 'bobot' => null],
        'B03' => ['hipotesis' => 'H01', 'pertanyaan' => 'Apakah albuminuria atau penanda kerusakan ginjal lain persisten dan telah dinilai penyebab sementaranya?', 'sumber' => 'ACR kuantitatif dengan satuan dan tanggal; urinalisis dicatat terpisah', 'arah' => null, 'bobot' => null],
        'B04' => ['hipotesis' => 'H01', 'pertanyaan' => 'Apakah temuan pencitraan mendukung penyakit kronis menurut dokter?', 'sumber' => 'Laporan USG atau pencitraan lain dan interpretasi dokter', 'arah' => null, 'bobot' => null],
        'B05' => ['hipotesis' => 'H02', 'pertanyaan' => 'Bagaimana urutan waktu diagnosis diabetes dan munculnya kelainan ginjal?', 'sumber' => 'Rekam medis diabetes dan pemeriksaan ginjal bertanggal', 'arah' => null, 'bobot' => null],
        'B06' => ['hipotesis' => 'H02', 'pertanyaan' => 'Apakah pola albuminuria dan perubahan eGFR sesuai dengan kemungkinan penyakit ginjal diabetik, atau terdapat gambaran tidak khas?', 'sumber' => 'Riwayat ACR, eGFR, kreatinin, dan penilaian dokter', 'arah' => null, 'bobot' => null],
        'B07' => ['hipotesis' => 'H02', 'pertanyaan' => 'Apakah retinopati diabetik diketahui, dan bagaimana relevansinya untuk tipe diabetes serta kasus ini?', 'sumber' => 'Hasil pemeriksaan mata atau rekam medis; bukan asumsi dari keluhan penglihatan', 'arah' => null, 'bobot' => null],
        'B08' => ['hipotesis' => 'H02', 'pertanyaan' => 'Adakah hematuria, sedimen abnormal, perubahan fungsi ginjal cepat, atau temuan lain yang memerlukan evaluasi penyebab selain diabetes?', 'sumber' => 'Urinalisis, mikroskopi sedimen, tren laboratorium, evaluasi dokter', 'arah' => null, 'bobot' => null],
        'B09' => ['hipotesis' => 'H03', 'pertanyaan' => 'Apakah hipertensi telah ada sebelum kelainan ginjal? Bagaimana durasi dan riwayat pengendaliannya?', 'sumber' => 'Rekam medis, tekanan darah berulang, catatan pengobatan', 'arah' => null, 'bobot' => null],
        'B10' => ['hipotesis' => 'H03', 'pertanyaan' => 'Apakah pola perubahan fungsi ginjal dan temuan urine sesuai dengan dugaan keterlibatan hipertensi menurut dokter?', 'sumber' => 'Tren eGFR, kreatinin, ACR, urinalisis, evaluasi dokter', 'arah' => null, 'bobot' => null],
        'B11' => ['hipotesis' => 'H03', 'pertanyaan' => 'Apakah terdapat kemungkinan penyakit ginjal lain yang menyebabkan hipertensi atau menjelaskan kelainan ginjal?', 'sumber' => 'Anamnesis, pemeriksaan klinis dan pemeriksaan tambahan sesuai indikasi dokter', 'arah' => null, 'bobot' => null],
        'B12' => ['hipotesis' => 'H04', 'pertanyaan' => 'Apakah keluarga memiliki diagnosis penyakit ginjal polikistik yang terdokumentasi, bukan hanya riwayat sakit ginjal tidak spesifik?', 'sumber' => 'Anamnesis keluarga; dokumen medis bila tersedia dan diizinkan', 'arah' => null, 'bobot' => null],
        'B13' => ['hipotesis' => 'H04', 'pertanyaan' => 'Apakah pola dan jumlah kista pada pencitraan memenuhi kriteria yang sesuai usia, riwayat keluarga, dan jenis penyakit yang dipertimbangkan?', 'sumber' => 'Laporan USG, CT atau MRI yang sudah tersedia; interpretasi dokter', 'arah' => null, 'bobot' => null],
        'B14' => ['hipotesis' => 'H04', 'pertanyaan' => 'Apakah kista sederhana atau penyakit kistik lain telah dipertimbangkan sebagai pembeda?', 'sumber' => 'Laporan pencitraan dan penilaian dokter', 'arah' => null, 'bobot' => null],
        'B15' => ['hipotesis' => 'H04', 'pertanyaan' => 'Jika pernah dilakukan atas indikasi klinis, apakah pemeriksaan genetik memberikan bukti yang relevan?', 'sumber' => 'Laporan pemeriksaan genetik dan interpretasi tenaga berwenang', 'arah' => null, 'bobot' => null],
    ],
];
