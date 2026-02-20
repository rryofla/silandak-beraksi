<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('laporan_kematian', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke Wilayah & User
            $table->foreignId('user_id')->constrained('users');      // Siapa yang input (Operator Desa)
            $table->foreignId('desa_id')->constrained('desas');      // Desa apa
            $table->foreignId('kecamatan_id')->constrained('kecamatans'); // Kecamatan apa

            // HEADER LAPORAN (Sesuai permintaan)
            $table->string('bulan_lapor'); // Contoh: "Januari"
            $table->year('tahun_lapor');   // Contoh: "2026"

            // DATA DETAIL WARGA MENINGGAL
            $table->string('no_rt');            // No. RT
            $table->string('nama_warga');       // Nama Warga Yang Meninggal
            $table->string('jenis_kelamin');    // Laki-laki / Perempuan
            $table->string('nik', 16);          // NIK (16 digit)
            $table->string('nok', 16);          // No. KK / NOK
            $table->date('tgl_meninggal');      // Tanggal (Hari bisa diambil dari sini)
            $table->string('tempat_pemakaman'); // Tempat Pemakaman
            $table->string('nama_pelapor');     // Yang Melapor (Keluarga/Ahli waris)
            $table->text('keterangan')->nullable(); // Keterangan

            // STATUS UNTUK ADMIN
            // 'pending' = Masuk menu Verifikasi
            // 'verified' = Masuk menu Data Kematian
            // 'rejected' = Ditolak
            $table->string('status')->default('pending'); 
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('laporan_kematian');
    }
};