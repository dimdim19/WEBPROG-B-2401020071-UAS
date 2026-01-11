<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StreetfoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * @return void
     */
    public function run(): void
    {
        DB::table('streetfoods')->insert([
            [
                'name' => 'Martabak Manis',
                'description' => 'Martabak manis yang memiliki berbagai topping pilihan seperti coklat, keju, kacang, dan masih banyak lagi.',
                'image' => 'https://i.pinimg.com/736x/a4/84/9a/a4849a63211da5f6282b7bc01166d575.jpg',
                'location' => 'Jl. Raya No. 10, Jakarta',
                'no_tlp' => '08123456789',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Sate Ayam',
                'description' => 'Sate ayam dengan bumbu kacang yang gurih, empuk, dan pedas.',
                'image' => 'https://i.pinimg.com/1200x/7c/d0/8b/7cd08bee35ca571f142e92d2b0bbcb9e.jpg',
                'location' => 'Jl. Merdeka No. 5, Bandung',
                'no_tlp' => '08234567890',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Nasi Goreng',
                'description' => 'Nasi goreng spesial dengan tambahan telur, ayam, dan sayuran segar.',
                'image' => 'https://i.pinimg.com/1200x/48/7f/2d/487f2d664ab0a17471c0229f39cee0b9.jpg',
                'location' => 'Jl. Sudirman No. 7, Surabaya',
                'no_tlp' => '08345678901',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
