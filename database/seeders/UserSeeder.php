<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Desa;
use App\Models\Kecamatan;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('password123'),
            'kecamatan_id' => null,
            'desa_id' => null,
            'level' => 'admin'
        ]);

        // Create operator users for each desa
        $desas = Desa::with('kecamatan')->get();
        foreach ($desas as $desa) {
            $desaName = strtolower(str_replace(' ', '', $desa->nama_desa));
            User::create([
                'nama' => 'Operator ' . $desa->nama_desa,
                'username' => 'opr' . $desaName,
                'password' => Hash::make('password123'),
                'kecamatan_id' => $desa->kecamatan_id,
                'desa_id' => $desa->id,
                'level' => 'operator'
            ]);
        }

        // Create viewer users for each kecamatan
        $kecamatans = Kecamatan::all();
        foreach ($kecamatans as $kecamatan) {
            $kecName = strtolower(str_replace(' ', '', $kecamatan->nama_kecamatan));
            User::create([
                'nama' => 'Viewer ' . $kecamatan->nama_kecamatan,
                'username' => $kecName,
                'password' => Hash::make('password123'),
                'kecamatan_id' => $kecamatan->id,
                'desa_id' => null,
                'level' => 'viewer'
            ]);
        }
    }
}