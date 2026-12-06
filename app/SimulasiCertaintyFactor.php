<?php

namespace App;

class SimulasiCertaintyFactor
{
    /**
     * @param  array<string, array{kelompok: string, uraian: string, bobot: float}>  $kriteria
     * @param  array<string, array{label: string, nilai: float|null}>  $pilihan
     * @param  array<string, string>  $jawaban
     * @return array{nilai: float|null, belum_diketahui: int, jejak: list<array{kode: string, uraian: string, bobot: float, jawaban: string, keyakinan: float, kontribusi: float, sebelumnya: float|null, gabungan: float}>}
     */
    public function hitung(array $kriteria, array $pilihan, array $jawaban): array
    {
        $gabungan = null;
        $belumDiketahui = 0;
        $jejak = [];

        foreach ($kriteria as $kode => $item) {
            $pilihanJawaban = $pilihan[$jawaban[$kode]];
            if ($pilihanJawaban['nilai'] === null) {
                $belumDiketahui++;

                continue;
            }
            $kontribusi = $item['bobot'] * $pilihanJawaban['nilai'];
            if ($kontribusi === 0.0) {
                continue;
            }
            $sebelumnya = $gabungan;
            $gabungan = $gabungan === null ? $kontribusi : $gabungan + $kontribusi * (1 - $gabungan);
            $jejak[] = [
                'kode' => $kode,
                'uraian' => $item['uraian'],
                'bobot' => $item['bobot'],
                'jawaban' => $pilihanJawaban['label'],
                'keyakinan' => $pilihanJawaban['nilai'],
                'kontribusi' => $kontribusi,
                'sebelumnya' => $sebelumnya,
                'gabungan' => $gabungan,
            ];
        }

        return ['nilai' => $gabungan, 'belum_diketahui' => $belumDiketahui, 'jejak' => $jejak];
    }
}
