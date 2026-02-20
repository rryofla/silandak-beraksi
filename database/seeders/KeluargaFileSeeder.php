<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KeluargaFile;
use App\Models\Desa;
use Faker\Factory;

class KeluargaFileSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create('id_ID');
        
        // Get all desa
        $desas = Desa::all();

        foreach ($desas as $desa) {
            // Generate 5-10 records per desa
            $count = rand(5, 10);
            
            for ($i = 0; $i < $count; $i++) {
                $keluarga = \App\Models\Keluarga::create([
                    'kk' => $faker->numerify('63############'),
                    'kecamatan_id' => $desa->kecamatan_id,
                    'desa_id' => $desa->id,
                    'alamat' => $faker->address,
                    'rt' => rand(1, 7),
                    'rw' => rand(1, 7),
                    'jumlah_anggota_id' => rand(1, 4),
                    'bangunan_id' => rand(1, 4),
                    'luas_bangunan_id' => rand(1, 4),
                    'atap_id' => rand(1, 4),
                    'lantai_id' => rand(1, 4),
                    'transportasi_id' => rand(1, 4),
                    'dinding_id' => rand(1, 4),
                    'pakaian_id' => rand(1, 4),
                    'makan_daging_id' => rand(1, 4),
                    'makan_id' => rand(1, 4),
                    'obat_id' => rand(1, 4),
                    'biaya_sekolah_id' => rand(1, 4),
                    'sumber_air_id' => rand(1, 4),
                    'sanitasi_bab_id' => rand(1, 4),
                    'sumber_penerangan_id' => rand(1, 4),
                    'energi_memasak_id' => rand(1, 4),
                    'pendidikan_id' => rand(1, 4),
                    'pekerjaan_id' => rand(1, 4),
                    'penghasilan_id' => rand(1, 4),
                    'aset_bisa_dijual_id' => rand(1, 4),
                    'p_pkh' => rand(0, 1),
                    'p_pbnt' => rand(0, 1),
                    'p_pbi_apbn' => rand(0, 1),
                    'p_pbi_apbd' => rand(0, 1),
                    'p_blt' => rand(0, 1),
                    'p_lansia' => rand(0, 1),
                    'p_anakterlantar' => rand(0, 1),
                    'p_gepeng' => rand(0, 1),
                    'p_rtlh' => rand(0, 1),
                    'p_kemiskinan_ekstrim' => rand(0, 1),
                    'p_inflansi' => rand(0, 1),
                    'p_disabilitas' => rand(0, 1),
                    'p_alatbantudisabilitas' => rand(0, 1),
                    'approve' => 1,
                    'user_id'=> $desa->id
                ]);

               
            }
        }
    }
}