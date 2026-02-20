<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('laporan_kematian', function (Blueprint $table) {
            //
        $table->string('no_rt')->nullable()->change();
        $table->string('nama_warga')->nullable()->change();
        $table->string('jenis_kelamin')->nullable()->change();
        $table->string('nik', 16)->nullable()->change();
        $table->string('nok', 16)->nullable()->change();
        $table->date('tgl_meninggal')->nullable()->change();
        $table->string('tempat_pemakaman')->nullable()->change();
        $table->string('nama_pelapor')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_kematian', function (Blueprint $table) {
            //
        });
    }
};
