# Lembar tinjauan dokter: calon hipotesis dan CF dinamis

Status: rancangan penelitian, belum disetujui dokter. Semua kolom bobot sengaja kosong. Tidak digunakan untuk diagnosis, terapi, atau pemeringkatan penyakit. Matriks ini sudah dipetakan ke alur tinjauan CF per hipotesis di `/cf-hipotesis`, melalui `config/cf_hipotesis.php` dan `app/CfHipotesis.php`. Semua bobot dan arah bukti bernilai `null`; semua hasil tetap “Belum dapat dihitung”. Simulasi PGK berbobot contoh tetap terpisah di `/simulasi-cf`.

Formulir dimuat sesuai pemetaan H01–H04 dan B01–B15, tanpa percabangan klinis buatan. Jawaban belum diketahui, pemeriksaan tidak dilakukan, informasi tersedia, ya, dan tidak dicatat berbeda; jawaban yang tidak dikirim dianggap belum diketahui. Pertanyaan terbuka/majemuk dapat ditandai informasi tersedia tanpa memaksakan ya/tidak. Sumber pemeriksaan merupakan rujukan tinjauan, bukan perintah pemeriksaan. Hasil menampilkan jejak setiap bukti dan bobot yang kosong, dapat dicetak, dan tidak disimpan dalam sesi atau database.

Batas implementasi: ini fondasi dinamis berbasis konfigurasi, bukan mesin diagnosis aktif. Mengisi bobot atau mengubah penanda persetujuan saja tidak mengaktifkan angka CF. Setelah dokter menyetujui definisi aturan, arah bukti, korelasi, pemetaan jawaban, metode konflik, dan percabangan, kalkulator serta pengujian kasus persetujuan harus ditambahkan secara eksplisit. Perubahan matriks pada dokumen perlu diselaraskan dengan konfigurasi; Markdown tidak dieksekusi sebagai aturan.

## 1. Cakupan calon hipotesis

| Kode | Calon hipotesis | Kedudukan | Keputusan dokter: pertahankan / ubah / hapus | Catatan |
| --- | --- | --- | --- | --- |
| H01 | Penyakit ginjal kronis (PGK) | Kondisi kronis; bukan penyebab spesifik | | |
| H02 | Penyakit ginjal diabetik / nefropati diabetik | Dugaan etiologi atau keterlibatan ginjal terkait diabetes; istilah final perlu ditetapkan dokter | | |
| H03 | Penyakit ginjal terkait hipertensi / nefropati hipertensi | Dugaan etiologi; hipertensi juga dapat merupakan akibat penyakit ginjal | | |
| H04 | Penyakit ginjal polikistik | Penyakit struktural/genetik; bukan sinonim kista ginjal sederhana | | |

H01 dapat bersamaan dengan H02, H03, atau H04. H02 dan H03 juga tidak otomatis saling meniadakan. Jangan menormalisasi nilai CF antarhipotesis agar jumlahnya 100%, atau memilih satu pemenang sebagai diagnosis. G1–G5 adalah kategori fungsi ginjal, bukan hipotesis penyakit terpisah.

## 2. Matriks pertanyaan dan bukti calon

Pertanyaan berikut adalah usulan untuk diskusi, bukan kriteria diagnosis yang telah ditetapkan. Setiap baris mewakili hubungan bukti–hipotesis yang perlu dinilai sendiri oleh dokter. Kolom CF bukan nilai yang wajib diisi sebelum definisi bukti dan metode pembobotan disepakati.

| Kode bukti | Hipotesis | Pertanyaan pembeda untuk ditinjau dokter | Sumber pemeriksaan / informasi | Arah: mendukung / menentang / tidak spesifik | Bobot CF | Syarat, pengecualian, dan revisi dokter |
| --- | --- | --- | --- | --- | --- | --- |
| B01 | H01 | Apakah terdapat kelainan struktur atau fungsi ginjal yang relevan dan bukti berlangsung setidaknya 3 bulan? Bukti apa yang diterima? | Riwayat laboratorium bertanggal, rekam medis, pencitraan, penilaian dokter | | | |
| B02 | H01 | Apakah eGFR berulang menunjukkan kelainan? Apakah perubahan akut atau kondisi yang membatasi interpretasi sudah dipertimbangkan? | eGFR, kreatinin serum, tanggal, metode perhitungan dan konteks klinis | | | |
| B03 | H01 | Apakah albuminuria atau penanda kerusakan ginjal lain persisten dan telah dinilai penyebab sementaranya? | ACR kuantitatif dengan satuan dan tanggal; urinalisis dicatat terpisah | | | |
| B04 | H01 | Apakah temuan pencitraan mendukung penyakit kronis menurut dokter? | Laporan USG atau pencitraan lain dan interpretasi dokter | | | |
| B05 | H02 | Bagaimana urutan waktu diagnosis diabetes dan munculnya kelainan ginjal? | Rekam medis diabetes dan pemeriksaan ginjal bertanggal | | | |
| B06 | H02 | Apakah pola albuminuria dan perubahan eGFR sesuai dengan kemungkinan penyakit ginjal diabetik, atau terdapat gambaran tidak khas? | Riwayat ACR, eGFR, kreatinin, dan penilaian dokter | | | |
| B07 | H02 | Apakah retinopati diabetik diketahui, dan bagaimana relevansinya untuk tipe diabetes serta kasus ini? | Hasil pemeriksaan mata atau rekam medis; bukan asumsi dari keluhan penglihatan | | | |
| B08 | H02 | Adakah hematuria, sedimen abnormal, perubahan fungsi ginjal cepat, atau temuan lain yang memerlukan evaluasi penyebab selain diabetes? | Urinalisis, mikroskopi sedimen, tren laboratorium, evaluasi dokter | | | |
| B09 | H03 | Apakah hipertensi telah ada sebelum kelainan ginjal? Bagaimana durasi dan riwayat pengendaliannya? | Rekam medis, tekanan darah berulang, catatan pengobatan | | | |
| B10 | H03 | Apakah pola perubahan fungsi ginjal dan temuan urine sesuai dengan dugaan keterlibatan hipertensi menurut dokter? | Tren eGFR, kreatinin, ACR, urinalisis, evaluasi dokter | | | |
| B11 | H03 | Apakah terdapat kemungkinan penyakit ginjal lain yang menyebabkan hipertensi atau menjelaskan kelainan ginjal? | Anamnesis, pemeriksaan klinis dan pemeriksaan tambahan sesuai indikasi dokter | | | |
| B12 | H04 | Apakah keluarga memiliki diagnosis penyakit ginjal polikistik yang terdokumentasi, bukan hanya riwayat sakit ginjal tidak spesifik? | Anamnesis keluarga; dokumen medis bila tersedia dan diizinkan | | | |
| B13 | H04 | Apakah pola dan jumlah kista pada pencitraan memenuhi kriteria yang sesuai usia, riwayat keluarga, dan jenis penyakit yang dipertimbangkan? | Laporan USG, CT atau MRI yang sudah tersedia; interpretasi dokter | | | |
| B14 | H04 | Apakah kista sederhana atau penyakit kistik lain telah dipertimbangkan sebagai pembeda? | Laporan pencitraan dan penilaian dokter | | | |
| B15 | H04 | Jika pernah dilakukan atas indikasi klinis, apakah pemeriksaan genetik memberikan bukti yang relevan? | Laporan pemeriksaan genetik dan interpretasi tenaga berwenang | | | |

Tidak semua pemeriksaan pada tabel wajib dikerjakan. Dokter menentukan indikasi; aplikasi tidak memerintahkan CT, MRI, biopsi, atau pemeriksaan genetik. Riwayat keluarga negatif tidak otomatis menyingkirkan penyakit genetik. Tidak adanya albuminuria atau retinopati tidak otomatis menyingkirkan penyakit ginjal diabetik. Hipertensi saja tidak membuktikan nefropati hipertensi.

## 3. Definisi aturan sebelum pembobotan

Isi satu lembar per aturan; salin tabel jika diperlukan.

| Isian | Keputusan dokter |
| --- | --- |
| Kode aturan dan hipotesis tujuan | |
| Populasi dan syarat kelayakan: usia, tipe diabetes, kondisi lain | |
| Bukti yang wajib tersedia | |
| Kondisi JIKA, termasuk AND / OR, batas nilai, satuan, serta waktu | |
| Kesimpulan MAKA dengan bahasa yang tidak menetapkan diagnosis otomatis | |
| Bukti mendukung | |
| Bukti menentang / keadaan yang membatalkan aturan | |
| Data tidak diketahui dan pemeriksaan tidak dilakukan | |
| Kondisi akut atau temuan yang harus keluar dari alur simulasi rutin | |
| Bukti yang saling berkaitan dan tidak boleh dihitung dua kali | |
| Bobot CF | |
| Dasar bobot / cara elisitasi dan rujukan halaman | |
| Pertanyaan lanjutan yang ditampilkan jika aturan cocok | |
| Batas penggunaan dan penjelasan hasil kepada pengguna | |
| Status: draf / revisi / disetujui untuk uji fiktif | |
| Penilai, tanggal, versi aturan | |

Bobot pada Tabel 4.2 laporan REVISI2 merupakan bobot awal penulis untuk simulasi PGK. Jangan memindahkannya otomatis ke H02–H04. Tidak diasumsikan bahwa skor 1–5 dibagi lima menghasilkan bobot yang valid; metode elisitasi perlu disepakati dan didokumentasikan.

## 4. Rancangan pertanyaan dinamis

1. Catat data dasar dan status setiap bukti: tersedia, belum diketahui, atau tidak dilakukan. Pisahkan jawaban negatif yang benar-benar diketahui dari data hilang.
2. Periksa kelayakan populasi dan kebutuhan tinjauan segera berdasarkan aturan yang disepakati dokter. Jangan menunggu skor CF untuk menangani keadaan yang membutuhkan pertolongan.
3. Tampilkan pertanyaan lanjutan sesuai aturan. Pemeriksaan inti yang disepakati tidak disembunyikan hanya karena tidak ada gejala.
4. Fakta baru dapat memicu aturan lain melalui forward chaining. Simpan alasan mengapa pertanyaan muncul atau dilewati.
5. Hitung CF secara terpisah hanya untuk hipotesis dengan pemetaan, bobot, dan metode yang telah disetujui untuk pengujian. Tidak ada pemetaan berarti “belum dapat dihitung”, bukan nol.
6. Tampilkan bukti pendukung, bukti yang bertentangan, keterbatasan data, versi aturan, dan jejak perhitungan. Nilai CF bukan probabilitas klinis.

Mesin saat ini hanya menggabungkan kontribusi positif dengan rumus CF baru = CF sebelumnya + kontribusi × (1 − CF sebelumnya). Mesin belum mendukung bobot negatif atau kombinasi bukti bertentangan. Keputusan dokter tentang arah bukti tidak boleh langsung dimasukkan ke rumus positif. Bukti berkorelasi, misalnya kreatinin dan eGFR yang dihitung dari kreatinin, perlu ditinjau agar tidak menggandakan dukungan.

## 5. Kasus uji yang perlu disepakati

| Kasus fiktif | Hal yang diperiksa | Hasil yang diharapkan menurut dokter |
| --- | --- | --- |
| Diabetes dengan kelainan ginjal tetapi bukti kronisitas belum tersedia | Jangan menyimpulkan PGK atau penyebab otomatis | |
| Diabetes dan hipertensi bersamaan | Beberapa hipotesis dapat tetap relevan; bukan satu pemenang | |
| Hipertensi muncul setelah kelainan ginjal | Jangan menganggap hipertensi pasti penyebab | |
| eGFR berubah cepat | Batas alur rutin dan kemungkinan gangguan akut | |
| Riwayat keluarga polikistik, pencitraan belum tersedia | Riwayat keluarga bukan diagnosis | |
| Kista sederhana pada pencitraan | Jangan menyamakannya dengan ginjal polikistik | |
| Semua bukti belum diketahui | Tidak menghasilkan nol sebagai risiko rendah | |
| Bukti mendukung dan menentang bersamaan | Penanganan konflik, bukan rumus positif saja | |
| Bukti sama muncul di beberapa pertanyaan | Cegah penghitungan ganda | |
| G1 atau G2 tanpa penanda kerusakan | Kategori eGFR saja tidak membuktikan PGK | |

## 6. Persetujuan untuk tahap berikutnya

| Isian | Keterangan |
| --- | --- |
| Nama dan gelar penilai | |
| Unit / peran | |
| Tanggal | |
| Versi lembar / aturan | |
| Daftar hipotesis yang disetujui untuk diuji | |
| Revisi dan pemeriksaan tambahan yang diperlukan | |
| Metode pembobotan dan penanganan bukti bertentangan | |
| Tanda tangan / bentuk persetujuan terdokumentasi | |

Persetujuan untuk uji fiktif bukan persetujuan penggunaan klinis. Sebelum memakai data pasien nyata diperlukan validasi, pengamanan, izin institusi, serta penilaian etik yang berlaku.

## Sumber dan batas interpretasi

- LAPORAN_SISTEM_PAKAR_KELOMPOK_3_REVISI2.pdf: bagian 1.4, 2.1.3–2.1.4, Tabel 4.2, bagian 6.4, dan Lampiran 3. Laporan hanya menyediakan bobot simulasi untuk PGK, bukan pemetaan CF diagnosis multipenyakit.
- KDIGO 2024, evaluasi dan pengelolaan PGK: https://kdigo.org/guidelines/ckd-evaluation-and-management/ . Rujukan dasar untuk ditelaah dokter; bukan validasi matriks calon di atas.
- Pertanyaan pembeda pada matriks merupakan usulan pengembangan yang memerlukan rujukan spesifik dan tinjauan dokter, bukan kutipan langsung atau aturan yang telah disahkan dalam laporan.
