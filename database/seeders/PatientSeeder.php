<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $demos = [
            [
                'kode' => 'DEMO-001',
                'usia' => 58,
                'riwayat' => 'Diabetes melitus · Hipertensi',
                'egfr' => 52,
                'tanggal_egfr' => '2026-11-10',
                'acr' => 85,
                'tanggal_acr' => '2026-11-10',
                'ada_riwayat_sebelumnya' => false,
            ],
            [
                'kode' => 'DEMO-002',
                'usia' => 46,
                'riwayat' => 'Diabetes melitus',
                'egfr' => 92,
                'tanggal_egfr' => '2026-11-11',
                'acr' => null,
                'tanggal_acr' => null,
                'ada_riwayat_sebelumnya' => false,
            ],
            [
                'kode' => 'DEMO-003',
                'usia' => 63,
                'riwayat' => 'Hipertensi',
                'egfr' => 68,
                'tanggal_egfr' => '2026-11-12',
                'acr' => 18,
                'tanggal_acr' => '2026-11-12',
                'ada_riwayat_sebelumnya' => false,
            ],
        ];

        foreach ($demos as $demo) {
            Patient::query()->firstOrCreate(
                ['kode' => $demo['kode']],
                $demo,
            );
        }
    }
}
