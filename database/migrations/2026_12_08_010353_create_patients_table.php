<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 40)->unique();
            $table->unsignedSmallInteger('usia');
            $table->string('riwayat');
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE public.patients ADD CONSTRAINT patients_usia_check CHECK (usia BETWEEN 0 AND 130)');
            DB::statement('ALTER TABLE public.patients ENABLE ROW LEVEL SECURITY');
            DB::statement('REVOKE ALL ON TABLE public.patients FROM PUBLIC, anon, authenticated');
            DB::statement('REVOKE ALL ON SEQUENCE public.patients_id_seq FROM PUBLIC, anon, authenticated');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
