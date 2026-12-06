<?php

namespace App;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CfHipotesis
{
    public function tinjau(array $jawaban): array
    {
        $basis = config('cf_hipotesis');
        Validator::make(['jawaban' => $jawaban], [
            'jawaban' => ['array:'.implode(',', array_keys($basis['bukti']))],
            'jawaban.*' => ['required', 'string', Rule::in(array_keys($basis['pilihan']))],
        ])->validate();

        $hasil = [];
        foreach ($basis['hipotesis'] as $kode => $nama) {
            $jejak = [];
            $bobotKosong = [];
            foreach ($basis['bukti'] as $id => $bukti) {
                if ($bukti['hipotesis'] !== $kode) {
                    continue;
                }
                $jejak[$id] = [...$bukti, 'jawaban' => $jawaban[$id] ?? 'belum_diketahui', 'kontribusi' => null];
                if ($bukti['bobot'] === null) {
                    $bobotKosong[] = $id;
                }
            }
            // ponytail: draf hanya meninjau bukti; tambah kalkulasi setelah aturan dan metode disetujui dokter.
            $hasil[$kode] = [
                'nama' => $nama,
                'nilai' => null,
                'status' => 'Belum dapat dihitung',
                'alasan' => 'Aturan, arah bukti, metode penggabungan, dan persetujuan dokter belum tersedia. Mengisi bobot saja tidak mengaktifkan perhitungan.',
                'bobot_kosong' => $bobotKosong,
                'jejak' => $jejak,
            ];
        }

        return $hasil;
    }
}
