<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Desa;
use App\Models\Kecamatan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. BERSIHKAN DATA LAMA (Agar tidak duplikat saat di-seed ulang)
        // Kita disable foreign key check dulu biar tidak error saat truncate
        // DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::disableForeignKeyConstraints();
        User::truncate();
        Desa::truncate();
        Kecamatan::truncate();
        Schema::enableForeignKeyConstraints();
        // DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. BUAT KECAMATAN SUNGAI LOBAN
        $kecamatan = Kecamatan::create([
            'nama_kecamatan' => 'Sungai Loban',
        ]);

        // 3. DAFTAR NAMA DESA DI SUNGAI LOBAN (Data Riil)
        // Saya masukkan semua 17 desa yang terdaftar. 
        // Hapus baris yang tidak perlu jika Anda hanya ingin 12 desa.
        $daftarDesa = [
            'Batu Meranti',
            'Biduri Bersujud',
            'Damar Indah',
            'Dwi Marga Utama',
            'Kerta Buana',
            'Marga Mulya',
            'Sari Mulya',
            'Sari Utama',
            'Sebamban Baru',
            'Sebamban Lama',
            'Sumber Makmur',
            'Sumber Sari', // Desa ke-12
            'Sungai Dua Laut',
            'Sungai Loban',
            'Tri Martani',
            'Tri Mulya',
            'Wanasari',
        ];

        // 4. LOOPING: BUAT DESA & AKUN OPERATORNYA
        foreach ($daftarDesa as $namaDesa) {
            // Buat Data Desa
            $desa = Desa::create([
                'nama_desa' => $namaDesa,
                'kecamatan_id' => $kecamatan->id,
            ]);

            // Buat Akun Operator untuk Desa tersebut
            // Username otomatis: huruf kecil tanpa spasi (contoh: 'sumbermakmur')
            $usernameDesa = strtolower(str_replace(' ', '', $namaDesa));

            User::create([
                'nama' => 'Operator Desa ' . $namaDesa,
                'username' => $usernameDesa, // Username sesuai nama desa
                'password' => Hash::make('123'), // Password sama semua biar mudah
                'level' => 'desa',
                'desa_id' => $desa->id,
                'kecamatan_id' => $kecamatan->id,
            ]);
        }

        // 5. BUAT 1 AKUN ADMIN KECAMATAN
        User::create([
            'nama' => 'Admin Kec. Sungai Loban',
            'username' => 'admin',
            'password' => Hash::make('123'),
            'level' => 'kecamatan',
            'kecamatan_id' => $kecamatan->id,
            'desa_id' => null, // Admin tidak terikat desa
        ]);

        // 6. BUAT AKUN SUPER ADMIN (Opsional, untuk maintenance)
        User::create([
            'nama' => 'Super Administrator',
            'username' => 'superadmin',
            'password' => Hash::make('admin123'),
            'level' => 'admin', // Level tertinggi
        ]);
    }
}