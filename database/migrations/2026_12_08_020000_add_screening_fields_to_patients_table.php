<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            $table->double('egfr')->nullable()->after('riwayat');
            $table->date('tanggal_egfr')->nullable()->after('egfr');
            $table->double('acr')->nullable()->after('tanggal_egfr');
            $table->date('tanggal_acr')->nullable()->after('acr');
            $table->boolean('ada_riwayat_sebelumnya')->default(false)->after('tanggal_acr');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE public.patients ADD CONSTRAINT patients_egfr_check CHECK (egfr IS NULL OR (egfr >= 0 AND egfr <= 1000000))');
            DB::statement('ALTER TABLE public.patients ADD CONSTRAINT patients_acr_check CHECK (acr IS NULL OR (acr >= 0 AND acr <= 1000000))');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE public.patients DROP CONSTRAINT IF EXISTS patients_egfr_check');
            DB::statement('ALTER TABLE public.patients DROP CONSTRAINT IF EXISTS patients_acr_check');
        }

        Schema::table('patients', function (Blueprint $table): void {
            $table->dropColumn([
                'egfr',
                'tanggal_egfr',
                'acr',
                'tanggal_acr',
                'ada_riwayat_sebelumnya',
            ]);
        });
    }
};
