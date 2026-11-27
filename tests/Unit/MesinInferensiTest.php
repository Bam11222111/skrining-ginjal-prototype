<?php

namespace Tests\Unit;

use App\MesinInferensi;
use PHPUnit\Framework\TestCase;

class MesinInferensiTest extends TestCase
{
    public function test_acr_yang_belum_tersedia_memicu_rantai_keterbatasan(): void
    {
        $jejak = (new MesinInferensi)->jalankan(['egfr' => 92, 'acr' => null, 'ada_riwayat_sebelumnya' => false]);

        $this->assertSame(['R02', 'R05', 'R03'], array_column($jejak, 'kode'));
        $this->assertSame(['Data skrining belum lengkap'], $jejak[2]['kondisi']);
        $this->assertSame('Penilaian dibatasi oleh data yang belum tersedia', $jejak[2]['hasil']);
    }

    public function test_kedua_hasil_tersedia_tidak_menyatakan_normal_atau_diagnosis(): void
    {
        $jejak = (new MesinInferensi)->jalankan(['egfr' => 52, 'acr' => 85, 'ada_riwayat_sebelumnya' => false]);

        $this->assertSame(['R04', 'R05'], array_column($jejak, 'kode'));
        $this->assertSame('Kedua hasil pemeriksaan dasar tersedia', $jejak[0]['hasil']);
    }

    public function test_kedua_hasil_yang_hilang_menunjukkan_kedua_penyebab(): void
    {
        $jejak = (new MesinInferensi)->jalankan(['egfr' => null, 'acr' => null, 'ada_riwayat_sebelumnya' => false]);

        $this->assertSame(['R01', 'R02', 'R05', 'R03'], array_column($jejak, 'kode'));
    }

    public function test_egfr_hilang_dengan_riwayat_tidak_memicu_aturan_riwayat_belum_tersedia(): void
    {
        $jejak = (new MesinInferensi)->jalankan(['egfr' => null, 'acr' => 18, 'ada_riwayat_sebelumnya' => true]);

        $this->assertSame(['R01', 'R03'], array_column($jejak, 'kode'));
    }

    public function test_fakta_tidak_terbawa_ke_pasien_berikutnya(): void
    {
        $mesin = new MesinInferensi;
        $mesin->jalankan(['egfr' => 92, 'acr' => null, 'ada_riwayat_sebelumnya' => false]);

        $jejak = $mesin->jalankan(['egfr' => 68, 'acr' => 18, 'ada_riwayat_sebelumnya' => false]);

        $this->assertSame(['R04', 'R05'], array_column($jejak, 'kode'));
    }
}
