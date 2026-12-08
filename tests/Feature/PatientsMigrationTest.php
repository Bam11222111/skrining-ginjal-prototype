<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PatientsMigrationTest extends TestCase
{
    public function test_patients_migration_creates_empty_table_and_can_roll_back(): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        $createMigration = require database_path('migrations/2026_12_08_010353_create_patients_table.php');
        $alterMigration = require database_path('migrations/2026_12_08_020000_add_screening_fields_to_patients_table.php');

        try {
            $createMigration->up();
            $this->assertTrue(Schema::hasColumns('patients', ['id', 'kode', 'usia', 'riwayat', 'created_at', 'updated_at']));
            $this->assertSame(0, DB::table('patients')->count());

            $alterMigration->up();
            $this->assertTrue(Schema::hasColumns('patients', ['egfr', 'tanggal_egfr', 'acr', 'tanggal_acr', 'ada_riwayat_sebelumnya']));

            $id = DB::table('patients')->insertGetId([
                'kode' => 'DEMO-TEST',
                'usia' => 58,
                'riwayat' => 'Hipertensi',
                'egfr' => 62.5,
                'tanggal_egfr' => '2026-11-10',
                'acr' => 40,
                'tanggal_acr' => '2026-11-10',
                'ada_riwayat_sebelumnya' => false,
            ]);
            $this->assertSame('DEMO-TEST', DB::table('patients')->find($id)->kode);

            $alterMigration->down();
            $this->assertFalse(Schema::hasColumn('patients', 'egfr'));

            $createMigration->down();
            $this->assertFalse(Schema::hasTable('patients'));
        } finally {
            DB::disconnect('sqlite');
        }
    }
}
