<?php

namespace Tests\Unit;

use App\SimulasiCertaintyFactor;
use PHPUnit\Framework\TestCase;

class SimulasiCertaintyFactorTest extends TestCase
{
    public function test_contoh_perhitungan_laporan_menghasilkan_09326(): void
    {
        $kriteria = [
            'F01' => ['kelompok' => 'Faktor risiko', 'uraian' => 'F01', 'bobot' => 0.8],
            'F02' => ['kelompok' => 'Faktor risiko', 'uraian' => 'F02', 'bobot' => 0.8],
            'G03' => ['kelompok' => 'Gejala', 'uraian' => 'G03', 'bobot' => 0.8],
        ];
        $pilihan = ['yakin' => ['label' => 'Yakin', 'nilai' => 0.8], 'cukup' => ['label' => 'Cukup yakin', 'nilai' => 0.6]];

        $hasil = (new SimulasiCertaintyFactor)->hitung($kriteria, $pilihan, ['F01' => 'yakin', 'F02' => 'cukup', 'G03' => 'yakin']);

        $this->assertEqualsWithDelta(0.932608, $hasil['nilai'], 0.0000001);
        $this->assertEqualsWithDelta(0.8128, $hasil['jejak'][1]['gabungan'], 0.0000001);
        $this->assertSame(0, $hasil['belum_diketahui']);
    }

    public function test_tidak_tahu_dan_tidak_tidak_menghasilkan_nilai_atau_risiko_rendah(): void
    {
        $kriteria = [
            'F01' => ['kelompok' => 'Faktor risiko', 'uraian' => 'F01', 'bobot' => 0.8],
            'G01' => ['kelompok' => 'Gejala', 'uraian' => 'G01', 'bobot' => 0.6],
        ];
        $pilihan = ['tidak_tahu' => ['label' => 'Tidak tahu', 'nilai' => null], 'tidak' => ['label' => 'Tidak', 'nilai' => 0.0]];

        $hasil = (new SimulasiCertaintyFactor)->hitung($kriteria, $pilihan, ['F01' => 'tidak_tahu', 'G01' => 'tidak']);

        $this->assertNull($hasil['nilai']);
        $this->assertSame(1, $hasil['belum_diketahui']);
        $this->assertSame([], $hasil['jejak']);
    }
}
