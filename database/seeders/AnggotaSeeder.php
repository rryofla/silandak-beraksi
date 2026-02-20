<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;
use App\Models\Keluarga;
use Faker\Factory;

class AnggotaSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create('id_ID');
        
        // Get all keluarga
        $keluargas = Keluarga::all();

        foreach ($keluargas as $keluarga) {
            // Create Kepala Keluarga
            Anggota::create([
                'nik' => $faker->numerify('################'),
                'nama' => $faker->name,
                'tmp_lahir' => $faker->city,
                'tgl_lahir' => $faker->dateTimeBetween('-60 years', '-30 years'),
                'sex' => '1',
                'status_perkawinan_id' => rand(1, 3),
                'hubungan_keluarga_id' => 1, // Kepala Keluarga
                'keluarga_id' => $keluarga->id,
                'kepemilikan_identitas_id' => rand(1, 4),
                'jamkes_id' => rand(1, 4),
                'disabilitas_id' => rand(1, 4),
                'partisipasi_sekolah_id' => rand(1, 4),
                'pendidikan_terakhir_id' => rand(1, 4),
                'gepeng' => $faker->randomElement(['ya', 'tidak']),               
                'status_lansia' => $faker->randomElement(['tidak', 'lansia', 'lansia tunggal']),
                'status_anak_terlantar' => $faker->randomElement(['ya', 'tidak']),
                'user_id' => rand(1, 4),
            ]);

            // Create Istri (Wife)
            Anggota::create([
                'nik' => $faker->numerify('################'),
                'nama' => $faker->name('female'),
                'tmp_lahir' => $faker->city,
                'tgl_lahir' => $faker->dateTimeBetween('-55 years', '-25 years'),
                'sex' => '2',
                'status_perkawinan_id' => rand(1, 3),
                'hubungan_keluarga_id' => 2, // Istri
                'keluarga_id' => $keluarga->id,
                'kepemilikan_identitas_id' => rand(1, 4),
                'jamkes_id' => rand(1, 4),
                'disabilitas_id' => rand(1, 4),
                'partisipasi_sekolah_id' => rand(1, 4),
                'pendidikan_terakhir_id' => rand(1, 4),
                'gepeng' => $faker->randomElement(['ya', 'tidak']),               
                'status_lansia' => $faker->randomElement(['tidak', 'lansia', 'lansia tunggal']),
                'status_anak_terlantar' => $faker->randomElement(['ya', 'tidak']),
                'user_id' => rand(1, 4),
            ]);

            // Create 2-3 Children
            $numChildren = rand(2, 3);
            for ($i = 0; $i < $numChildren; $i++) {
                Anggota::create([
                    'nik' => $faker->numerify('################'),
                    'nama' => $faker->name,
                    'tmp_lahir' => $faker->city,
                    'tgl_lahir' => $faker->dateTimeBetween('-25 years', '-5 years'),
                    'sex' => $faker->randomElement([1, 2]),
                    'status_perkawinan_id' => 1, // Belum Kawin
                    'hubungan_keluarga_id' => 3, // Anak
                    'keluarga_id' => $keluarga->id,
                    'kepemilikan_identitas_id' => rand(1, 4),
                    'jamkes_id' => rand(1, 4),
                    'disabilitas_id' => rand(1, 4),
                    'partisipasi_sekolah_id' => rand(1, 4),
                    'pendidikan_terakhir_id' => rand(1, 4),
                    'gepeng' => $faker->randomElement(['ya', 'tidak']),               
                    'status_lansia' => $faker->randomElement(['tidak', 'lansia', 'lansia tunggal']),
                    'status_anak_terlantar' => $faker->randomElement(['ya', 'tidak']),
                    'user_id' => rand(1, 4),
                ]);
            }
        }
    }
}