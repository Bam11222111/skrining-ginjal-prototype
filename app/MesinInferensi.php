<?php

namespace App;

class MesinInferensi
{
    /**
     * @param  array{egfr: int|float|null, acr: int|float|null, ada_riwayat_sebelumnya: bool}  $pemeriksaan
     * @return list<array{kode: string, kondisi: list<string>, hasil: string}>
     */
    public function jalankan(array $pemeriksaan): array
    {
        $fakta = [
            $pemeriksaan['egfr'] === null ? 'eGFR belum tersedia' : 'eGFR tersedia',
            $pemeriksaan['acr'] === null ? 'ACR urine belum tersedia' : 'ACR urine tersedia',
        ];
        if (! $pemeriksaan['ada_riwayat_sebelumnya']) {
            $fakta[] = 'Riwayat pemeriksaan sebelumnya belum tersedia';
        }

        // Aturan contoh untuk demonstrasi, bukan aturan klinis yang disetujui.
        $aturan = [
            ['kode' => 'R03', 'kondisi' => ['Data skrining belum lengkap'], 'hasil' => 'Penilaian dibatasi oleh data yang belum tersedia'],
            ['kode' => 'R01', 'kondisi' => ['eGFR belum tersedia'], 'hasil' => 'Data skrining belum lengkap'],
            ['kode' => 'R02', 'kondisi' => ['ACR urine belum tersedia'], 'hasil' => 'Data skrining belum lengkap'],
            ['kode' => 'R04', 'kondisi' => ['eGFR tersedia', 'ACR urine tersedia'], 'hasil' => 'Kedua hasil pemeriksaan dasar tersedia'],
            ['kode' => 'R05', 'kondisi' => ['Riwayat pemeriksaan sebelumnya belum tersedia'], 'hasil' => 'Bukti kronisitas belum dapat dinilai dari data contoh ini'],
        ];
        $jejak = [];
        $dijalankan = [];

        do {
            $adaFaktaBaru = false;
            foreach ($aturan as $aturanSaatIni) {
                if (isset($dijalankan[$aturanSaatIni['kode']]) || array_diff($aturanSaatIni['kondisi'], $fakta) !== []) {
                    continue;
                }

                $dijalankan[$aturanSaatIni['kode']] = true;
                $jejak[] = $aturanSaatIni;
                if (! in_array($aturanSaatIni['hasil'], $fakta, true)) {
                    $fakta[] = $aturanSaatIni['hasil'];
                    $adaFaktaBaru = true;
                }
            }
        } while ($adaFaktaBaru);

        return $jejak;
    }
}
