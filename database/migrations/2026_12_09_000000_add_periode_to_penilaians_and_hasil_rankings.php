<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom periode (format YYYY-MM) ke penilaian dan hasil ranking.
     * Data yang sudah ada otomatis masuk ke periode bulan berjalan.
     */
    public function up(): void
    {
        $periode = now()->format('Y-m');

        Schema::table('penilaians', function (Blueprint $table) use ($periode) {
            $table->string('periode', 7)->default($periode)->after('kriteria_id');
            $table->index('periode');
            $table->unique(['karyawan_id', 'kriteria_id', 'periode']);
        });

        Schema::table('hasil_rankings', function (Blueprint $table) use ($periode) {
            $table->string('periode', 7)->default($periode)->after('nama');
            $table->index('periode');
        });
    }

    public function down(): void
    {
        Schema::table('penilaians', function (Blueprint $table) {
            $table->dropUnique(['karyawan_id', 'kriteria_id', 'periode']);
            $table->dropIndex(['periode']);
            $table->dropColumn('periode');
        });

        Schema::table('hasil_rankings', function (Blueprint $table) {
            $table->dropIndex(['periode']);
            $table->dropColumn('periode');
        });
    }
};
