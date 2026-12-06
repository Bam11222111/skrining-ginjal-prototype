# Dokumentasi prototipe skrining ginjal

## Tujuan dan batas penggunaan

Prototipe penelitian ini membantu diskusi dengan dokter spesialis mengenai tampilan ringkasan pemeriksaan pada pasien diabetes melitus dan/atau hipertensi. Data yang ditampilkan seluruhnya **fiktif**. Aplikasi belum siap dipakai dalam pelayanan atau untuk data pasien nyata: belum ada autentikasi, pengaturan hak akses, penyimpanan klinis, audit, ataupun validasi klinis.

Aturan saat ini hanya contoh untuk menjelaskan metode. Aplikasi **tidak menentukan diagnosis PGK, tingkat risiko, penyebab penyakit, urgensi, atau terapi**. Data yang belum lengkap tidak berarti risiko rendah; tersedianya dua hasil juga tidak berarti hasilnya normal. Certainty Factor tersedia sebagai simulasi matematika dengan bobot awal penulis yang belum divalidasi, bukan sebagai penilaian klinis.

## Menjalankan aplikasi

Di PowerShell, masuk ke folder proyek lalu jalankan:

```powershell
cd skrining-ginjal
php artisan serve --host=127.0.0.1 --port=8000
```

Buka alamat yang ditampilkan oleh perintah tersebut. Dari daftar pasien, pilih **Lihat ringkasan** untuk melihat pemeriksaan dan jejak aturan. Gunakan pencarian kode atau penyaring ketersediaan hasil. Prototipe ini menggunakan Blade dan CSS lokal, tanpa memerlukan pembangunan aset npm untuk halaman ini.
-
### Menambahkan pasien contoh

1. Pilih **Tambah pasien contoh**, lalu masukkan usia dan riwayat diabetes, hipertensi, atau keduanya. Kode DEMO dibuat otomatis.
2. Jika tersedia, isi hasil eGFR dalam mL/menit/1,73 m² dan hasil ACR urine dalam mg/g. Isi tanggal pengambilan masing-masing hasil; tanggalnya boleh berbeda. Kosongkan nilai dan tanggal jika hasil belum tersedia.
3. Pilih **Tambah pasien contoh**, lalu buka ringkasannya untuk melihat jejak aturan. Penyaring hasil belum lengkap mencakup eGFR atau ACR yang belum tersedia.

Nilai negatif, tanggal tanpa hasil, hasil tanpa tanggal, dan tanggal masa depan ditolak. Batas angka pada formulir merupakan pembatas masukan teknis, bukan rentang normal klinis. Data contoh tersimpan sementara, maksimal 20 tambahan per sesi pada konfigurasi lokal atau 3 tambahan saat sesi menggunakan cookie di Vercel. Data dapat hilang saat sesi berakhir. Jangan masukkan nama, identitas, atau hasil pasien nyata.

Pada Vercel, data sesi contoh disimpan dalam cookie terenkripsi di peramban, bukan database permanen. Jawaban simulasi disimpan sementara dan hasil dihitung kembali ketika dibuka. Kunci `APP_KEY` disimpan sebagai rahasia di pengaturan Vercel; jangan memasukkannya ke repositori. `Dockerfile.vercel`, `Caddyfile`, dan `vercel.json` menjalankan Laravel melalui kontainer. Untuk penyimpanan yang tahan lama diperlukan layanan eksternal serta pengamanan dan validasi tambahan.

ACR merupakan hasil laboratorium urine, bukan pengukuran yang dihitung oleh aplikasi. Dokter atau petugas berwenang dapat memasukkan hasil laporan laboratorium jika itu sesuai alur klinik; siapa yang memasukkan dan memeriksa data masih harus ditentukan bersama klinik.

### Simulasi Certainty Factor

1. Pada daftar pasien, pilih **Isi kuesioner simulasi** di ringkasan pasien contoh, atau buka **Simulasi Certainty Factor** dan pilih pasien contoh.
2. Isi kriteria faktor risiko, gejala, dan hasil pemeriksaan berdasarkan data fiktif. Pilihan awal adalah **Tidak tahu**; gunakan pilihan ini jika informasi belum tersedia. Jawaban pemeriksaan di kuesioner dimasukkan manual dan **belum otomatis dicocokkan** dengan hasil eGFR atau ACR pada ringkasan pasien.
3. Pilih **Lihat hasil simulasi**. Halaman hasil menunjukkan data pasien contoh, jejak forward chaining tentang kelengkapan pemeriksaan, nilai CF contoh jika ada kontribusi positif, jumlah jawaban yang tidak diketahui, dan langkah perhitungannya. Buka **Lihat semua jawaban** untuk memeriksa seluruh masukan.
4. Hasil terakhir tersimpan sementara di sesi peramban dan diganti saat simulasi baru dijalankan. Data sesi dapat disimpan di server sesuai konfigurasi; jangan masukkan data pasien nyata.

### Dasar dan batas simulasi

Laporan “Sistem Pakar Skrining Risiko Penyakit Ginjal Kronis pada Pasien Diabetes Melitus dan Hipertensi Menggunakan Metode Certainty Factor”, Tabel 4.2 pada halaman 17, memuat lima faktor risiko, enam gejala, dan lima kriteria pemeriksaan. Bobotnya **disusun penulis sebagai nilai awal**, bukan nilai yang telah disetujui dokter. Tabel 4.1 dan penjelasan setelah Tabel 4.2 menyebutkan bahwa nilai serta aturan masih memerlukan validasi pakar. Daftar dan bobot tersebut digunakan pada simulasi penelitian ini.

Untuk setiap jawaban yang memberi kontribusi positif, sistem menghitung **bobot penulis × keyakinan jawaban**. Kontribusi digabung berurutan menggunakan rumus **CF gabungan sebelumnya + kontribusi berikutnya × (1 − CF gabungan sebelumnya)**. Jejak menampilkan nilai untuk setiap langkah. Sebagai uji matematika, contoh laporan F01 = yakin, F02 = cukup yakin, dan G03 = yakin menghasilkan 0,932608, ditampilkan sebagai **0,9326**.

Perbedaan yang disengaja dari laporan:

- Tabel 2.2 laporan memberi nilai 0,2 untuk “Tidak tahu”. Dalam prototipe ini, **Tidak tahu tidak dihitung sebagai bukti positif**, agar informasi yang belum tersedia tidak meningkatkan nilai simulasi. Ini adalah penyimpangan dari rancangan laporan dan perlu dibahas dengan pembimbing serta pakar.
- “Tidak” bernilai nol sebagai **tidak ada dukungan positif dalam model contoh**; bukan bukti bahwa pasien tidak mempunyai PGK. Bila tidak ada kontribusi positif, sistem menampilkan “Belum ada nilai”, bukan risiko rendah.
- Tabel 4.3 laporan mengusulkan ambang rendah, sedang, dan tinggi, termasuk aturan faktor risiko disertai gejala minimal sedang. Ambang dan aturan tersebut belum divalidasi, sehingga aplikasi tidak mengeluarkan kategori risiko, persentase peluang penyakit, atau saran berdasarkan skor. Nilai CF tidak boleh dianggap probabilitas klinis.
- Aplikasi belum menyediakan halaman pengelolaan basis pengetahuan oleh admin/pakar. Daftar kriteria dan bobot contoh berada di konfigurasi proyek; perubahan memerlukan pengembangan dan peninjauan, bukan persetujuan klinis otomatis.

Forward chaining yang sudah ada memeriksa ketersediaan eGFR, ACR, dan riwayat pemeriksaan. Simulasi CF menghitung jawaban kuesioner secara terpisah; hasil forward chaining tidak dimasukkan otomatis sebagai nilai CF. Kedua proses belum menetapkan kronisitas atau diagnosis, dan tidak menggantikan penilaian dokter.

Untuk menjalankan pengujian:

```powershell
php artisan test
```

## Cara kerja forward chaining

Forward chaining adalah penalaran yang dimulai dari **fakta**, lalu mencocokkan fakta dengan kondisi aturan. Ketika seluruh kondisi aturan terpenuhi, hasil aturan ditambahkan sebagai fakta baru. Fakta baru tersebut dapat memenuhi kondisi aturan lain. Proses berulang sampai tidak ada fakta baru; tiap aturan dijalankan paling banyak sekali dalam satu proses. Jejak memuat kode aturan, kondisi yang cocok, dan hasilnya.

```mermaid
flowchart TD
    A[Data pemeriksaan fiktif] --> B[Bentuk fakta awal]
    B --> C[Cocokkan kondisi aturan dengan fakta]
    C --> D{Ada aturan yang cocok dan belum dijalankan?}
    D -->|Ya| E[Catat jejak dan tambahkan hasil sebagai fakta]
    E --> C
    D -->|Tidak| F[Tampilkan jejak untuk ditinjau dokter]
```

Fakta awal yang dipakai adalah ketersediaan eGFR dan ACR urine serta belum tersedianya riwayat pemeriksaan sebelumnya. Nilai eGFR dan ACR ditampilkan, tetapi **nilainya belum ditafsirkan** oleh aturan. Setiap pasien contoh memiliki paling banyak satu hasil untuk masing-masing jenis pemeriksaan. Tanggal eGFR dan ACR dapat berbeda, tetapi dua tanggal dari jenis pemeriksaan berbeda tidak membuktikan kronisitas.

## Daftar aturan contoh

| Kode | Kondisi | Fakta yang dihasilkan |
| --- | --- | --- |
| R01 | eGFR belum tersedia | Data skrining belum lengkap |
| R02 | ACR urine belum tersedia | Data skrining belum lengkap |
| R03 | Data skrining belum lengkap | Penilaian dibatasi oleh data yang belum tersedia |
| R04 | eGFR tersedia **dan** ACR urine tersedia | Kedua hasil pemeriksaan dasar tersedia |
| R05 | Riwayat pemeriksaan sebelumnya belum tersedia | Bukti kronisitas belum dapat dinilai dari data contoh ini |

R01 dan R02 dapat sama-sama tercatat jika kedua hasil belum tersedia. Hasil yang sama disimpan sebagai satu fakta, sehingga R03 tidak berulang. R05 hanya menyatakan keterbatasan contoh ini; sistem belum menilai kronisitas dari hasil bertanggal atau bukti klinis lain. Aturan dan kata-katanya belum disetujui dokter dan bukan pengganti pedoman klinis.

### Contoh penelusuran DEMO-002

1. Fakta awal: eGFR tersedia, ACR urine belum tersedia, dan riwayat pemeriksaan sebelumnya belum tersedia.
2. **R02** cocok: ACR belum tersedia → data skrining belum lengkap.
3. **R05** cocok karena riwayat sebelumnya belum tersedia → bukti kronisitas belum dapat dinilai dari data contoh ini.
4. Pada putaran berikutnya, **R03** memakai fakta baru dari R02 → penilaian dibatasi oleh data yang belum tersedia.
5. **R04 tidak cocok**, karena ACR belum tersedia. Tidak ada kesimpulan bahwa pasien sehat atau sakit.

## Usulan pengelompokan hasil eGFR dan ACR

Bagian ini merupakan bahan diskusi dengan dokter, **belum diterapkan dalam aplikasi dan belum divalidasi secara klinis**. Mesin inferensi yang ada saat ini hanya memeriksa ketersediaan hasil. Kategori di bawah bukan diagnosis, penentuan penyebab, atau tingkat risiko individual.

### ACR urine

ACR adalah rasio albumin terhadap kreatinin dalam urine. Tabel berikut memakai satuan **mg/g**; hasil dalam satuan lain memerlukan penanganan satuan yang disetujui dokter sebelum dibandingkan.

| Kategori | ACR (mg/g) | Keterangan |
| --- | ---: | --- |
| A1 | Kurang dari 30 | Normal sampai sedikit meningkat |
| A2 | 30 sampai 300 | Meningkat |
| A3 | Lebih dari 300 | Sangat meningkat |

ACR yang meningkat dapat berkaitan dengan kerusakan penyaring ginjal, termasuk pada pasien dengan diabetes atau hipertensi. Hasil juga dapat dipengaruhi keadaan lain, misalnya infeksi, olahraga berat, atau menstruasi. ACR saja tidak dapat menentukan penyebabnya; dokter menilai konteks klinis dan kebutuhan pemeriksaan ulang.

**Jalur urine:** ginjal menyaring darah melalui glomerulus. Cairan hasil penyaringan melewati tubulus ginjal dan menjadi urine, kemudian mengalir melalui ureter ke kandung kemih dan keluar melalui uretra. ACR tinggi saja tidak menunjukkan adanya sumbatan di saluran kemih.

### eGFR

eGFR adalah perkiraan laju filtrasi glomerulus, yaitu kemampuan ginjal menyaring darah. Tabel ini memakai satuan **mL/menit/1,73 m²**.

| Kategori | eGFR (mL/menit/1,73 m²) | Keterangan |
| --- | ---: | --- |
| G1 | 90 atau lebih | Normal atau tinggi |
| G2 | 60 sampai kurang dari 90 | Sedikit menurun |
| G3a | 45 sampai kurang dari 60 | Menurun ringan–sedang |
| G3b | 30 sampai kurang dari 45 | Menurun sedang–berat |
| G4 | 15 sampai kurang dari 30 | Menurun berat |
| G5 | Kurang dari 15 | Penurunan sangat berat |

Kategori G1 atau G2 saja tidak membuktikan PGK. Satu hasil abnormal juga belum memastikan PGK: dokter perlu menilai bukti kelainan yang berlangsung setidaknya tiga bulan serta kemungkinan kondisi lain, termasuk gangguan ginjal akut.

### Contoh usulan aturan

- **Jika** ACR 85 mg/g, **maka** kategori A2, karena berada pada rentang 30–300 mg/g.
- **Jika** eGFR 52 mL/menit/1,73 m², **maka** kategori G3a, karena berada pada rentang 45 sampai kurang dari 60.
- **Batas penilaian:** kedua kategori tersebut bukan diagnosis PGK atau penetapan penyebab. Hasil harus ditinjau dokter bersama riwayat, tanggal, dan bukti klinis lainnya.

Sumber pengelompokan untuk diskusi: [KDIGO — pedoman evaluasi dan pengelolaan PGK 2024](https://kdigo.org/guidelines/ckd-evaluation-and-management/). Sebelum menerapkan aturan, pastikan batas, satuan, populasi, pengecualian, dan tampilan hasil ditinjau serta disetujui dokter.

## Hasil wawancara dokter di rumah sakit

**Sumber:** transkrip wawancara yang diberikan peneliti; tanggal wawancara dan identitas narasumber belum dicantumkan. Bagian berikut adalah ringkasan awal, bukan kutipan yang telah diverifikasi. Beberapa kata pada transkrip tampak salah dikenali dan perlu diperiksa kembali dengan rekaman atau narasumber. Wawancara ini belum berarti dokter menyetujui aturan, bobot, hasil aplikasi, atau penggunaannya dalam pelayanan.

| Topik | Ringkasan wawancara | Implikasi rancangan yang perlu dikonfirmasi |
| --- | --- | --- |
| Penyebab dan stadium | Dokter menyebut diabetes dan hipertensi sebagai penyebab yang sering dijumpai, serta menggunakan eGFR untuk membahas stadium. Pemeriksaan penyebab dapat memerlukan pemeriksaan lain. | Bedakan riwayat faktor risiko, temuan pemeriksaan, kategori eGFR, dan penyebab yang dinilai dokter. Jangan tetapkan penyebab secara otomatis. |
| Gejala | Dokter menyebut mudah lelah, bengkak pada kedua kaki, urine berbusa, perubahan jumlah urine, mual, dan muntah; gejala tidak spesifik. | Rancang pencatatan gejala sebagai informasi tambahan. Gejala saja tidak cukup untuk menetapkan PGK; tidak adanya gejala juga tidak menyingkirkan PGK. |
| Faktor risiko | Dokter menyebut penyakit penyerta, riwayat keluarga dan penggunaan obat jangka panjang. | Tanyakan struktur data dan siapa yang memasukkan informasi; jangan menetapkan sebab hanya dari satu faktor. |
| Pemeriksaan | Dokter menyebut urine lengkap, ureum, kreatinin, darah lengkap, elektrolit, eGFR, dan USG abdomen sesuai kebutuhan. Pada bagian sekitar 09:55–10:25, pemeriksaan tersebut dibahas sebagai data klinis. | Konfirmasi mana yang tersedia dan diperlukan dalam alur skrining. Simpan hasil dengan tanggal, jenis, nilai atau temuan, serta satuan bila relevan. |
| Kronisitas | Dokter menjelaskan bahwa penilaian kronisitas mempertimbangkan laboratorium dan dapat dibantu temuan USG, serta perlu membedakan gangguan akut dan kronis. | Rancang riwayat pemeriksaan bertanggal dan pencatatan temuan USG untuk tinjauan dokter. Temuan tunggal tidak otomatis memastikan kronisitas. |
| Skor | Sekitar 17:42–18:48, dokter mengusulkan hasil skrining berbentuk angka dengan kriteria dan dasar literatur yang kuat. | Cari dan evaluasi instrumen yang sesuai dengan populasi dan tujuan penelitian sebelum memakai skor. Wawancara belum menetapkan kriteria, angka, bobot, ambang, ataupun validitas skor. |
| Pelaksanaan dan validasi | Sekitar 15:41–16:28, pembagian tugas pengisian belum diputuskan; dokter menyampaikan keterbatasan waktu. Sekitar 18:57–19:08, dokter menyatakan hasil dapat dilihat nanti. | Konfirmasi apakah peneliti, petugas, atau dokter memasukkan data dan bagaimana dokter meninjau aturan. Pernyataan tersebut adalah kesediaan awal yang bersifat tentatif, belum merupakan validasi. |

Penyebutan protein pada urine tidak otomatis berarti pemeriksaan **ACR kuantitatif** tersedia. Urinalisis atau dipstick protein dan ACR merupakan hasil yang berbeda; jangan mengubah hasil dipstick menjadi angka atau kategori ACR. Tanyakan kepada laboratorium dan dokter pemeriksaan mana yang tersedia, lengkap dengan satuan dan tanggalnya.

### Hal yang perlu diperiksa terhadap pedoman dan pakar

- Pembahasan biopsi dalam wawancara berkaitan dengan penelusuran penyebab; kebutuhan biopsi ditentukan secara individual, dan tidak semua pasien memerlukan biopsi untuk penilaian PGK.
- Gejala dapat tidak ada pada tahap awal dan tidak khas. Bengkak, kelelahan, atau urine berbusa bukan bukti tunggal PGK.
- Contoh angka tekanan darah, gula darah, HbA1c, waktu pemeriksaan ulang, pengobatan, dan asupan protein dalam percakapan tidak otomatis menjadi target atau aturan universal. Penerapannya perlu ditentukan secara individual oleh dokter dan diverifikasi dengan pedoman yang sesuai. Prototipe tidak memberikan rekomendasi obat atau diet.
- Deskripsi penyebab dan mekanisme penyakit pada transkrip perlu diverifikasi; riwayat diabetes atau hipertensi tidak membuktikan bahwa keduanya penyebab kerusakan ginjal pasien tertentu.

### Tindak lanjut penelitian

1. Konfirmasi ringkasan dengan dokter dan catat tanggal wawancara, peran narasumber, serta koreksi transkrip sesuai persetujuan dan aturan penelitian.
2. Tetapkan tujuan skor yang ingin diukur, populasi, data yang tersedia, serta pembanding klinis. Telusuri literatur untuk instrumen yang sudah dikembangkan dan divalidasi pada populasi yang relevan.
3. Bersama dokter, periksa setiap kriteria, satuan, data yang hilang, ambang, sumber, dan cara menjelaskan hasil. Susun kasus uji termasuk tanpa gejala, hasil tidak lengkap, kemungkinan akut, dan bukti kronisitas.
4. Tentukan cara mengevaluasi hasil terhadap penilaian klinis, termasuk kemampuan mendeteksi kasus dan kemungkinan hasil positif atau negatif yang keliru. Jangan menyamakan skor atau Certainty Factor dengan probabilitas klinis tervalidasi.
5. Tinjau ulang pembagian tugas, alur penyimpanan, izin penelitian dan etik sebelum mempertimbangkan penggunaan data pasien nyata.

## Susunan kode

| Berkas | Peran |
| --- | --- |
| `routes/web.php` | Mengelola data fiktif dan kuesioner dalam sesi serta memanggil kedua mesin. |
| `app/MesinInferensi.php` | Membentuk fakta, menyimpan aturan contoh, menjalankan pencocokan berulang, dan menghasilkan jejak. |
| `app/SimulasiCertaintyFactor.php` | Menghitung kontribusi positif dan jejak gabungan CF untuk simulasi. |
| `config/simulasi_cf.php` | Menyimpan kriteria, bobot awal penulis, dan skala jawaban simulasi. |
| `resources/views/skrining.blade.php` | Menampilkan data dan jejak dalam bahasa Indonesia. |
| `resources/views/simulasi-cf.blade.php` dan `resources/views/hasil-cf.blade.php` | Menampilkan kuesioner dan hasil simulasi. |
| `public/skrining.css` | Mengatur tampilan halaman. |
| `tests/Unit/MesinInferensiTest.php` | Menguji rantai aturan, hasil tersedia atau hilang, dan pemisahan fakta antar pasien. |
| `tests/Unit/SimulasiCertaintyFactorTest.php` | Menguji rumus contoh dan penanganan jawaban yang tidak diketahui. |
| `tests/Feature/SkriningTest.php` | Menguji halaman, penyaringan, serta tampilan jejak. |

## Langkah penelitian selanjutnya

1. Konfirmasi hasil wawancara dan observasi alur kerja klinik untuk menetapkan tujuan, pengguna, serta ketersediaan data.
2. Susun aturan klinis bersama pakar berdasarkan pedoman dan versi yang dipilih; catat sumber, kondisi, pengecualian, bukti, dan persetujuan pakar untuk setiap aturan.
3. Rancang penanganan nilai, satuan, tanggal, riwayat, data hilang, dan temuan yang memerlukan penanganan segera. Jangan menyimpulkan kronisitas dari satu hasil.
4. Uji kasus termasuk batas nilai, hasil tidak valid, data tidak lengkap, dan riwayat yang berbeda; bandingkan dengan penilaian pakar sebelum mempertimbangkan penggunaan klinis.
5. Sebelum menggunakan data pasien, rancang keamanan, hak akses, audit, serta ikuti izin dan ketentuan etik yang berlaku.

Rujukan diskusi: [KDIGO, pedoman evaluasi dan pengelolaan PGK 2024](https://kdigo.org/guidelines/ckd-evaluation-and-management/). Pedoman ini belum diterjemahkan menjadi aturan klinis dalam prototipe.
