<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// --- POSISI YANG BENAR: DI SINI (DI LUAR CLASS) ---
use App\Models\Kecamatan;
use App\Models\Desa;

class WilayahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat 1 Kecamatan Contoh
        $kec = Kecamatan::create(['nama_kecamatan' => 'Simpang Empat']);

        // Buat 2 Desa di Kecamatan tersebut
        Desa::create(['nama_desa' => 'Kampung Baru', 'kecamatan_id' => $kec->id]);
        Desa::create(['nama_desa' => 'Barokah', 'kecamatan_id' => $kec->id]);
    }
}