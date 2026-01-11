<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * @return void
     */
    public function run(): void
    {
        DB::table('menus')->insert([
            [
                'streetfood_id' => 1, // Mengacu ke streetfood_id 'Martabak Manis'
                'nama' => 'Martabak Coklat Keju',
                'image' => 'https://i.pinimg.com/736x/a5/43/bf/a543bf8e04ff0f54cff313173af6d9fd.jpg',
                'harga' => 20000,
                'deskripsi' => 'Martabak dengan topping coklat dan keju yang lezat.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'streetfood_id' => 1, // Mengacu ke streetfood_id 'Martabak Manis'
                'nama' => 'Martabak Kacang',
                'image' => 'https://i.pinimg.com/736x/27/3c/f0/273cf06349cbd49a8191009f746ced09.jpg',
                'harga' => 18000,
                'deskripsi' => 'Martabak dengan topping kacang yang gurih.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'streetfood_id' => 2, // Mengacu ke streetfood_id 'Sate Ayam'
                'nama' => 'Sate Ayam Bumbu Kacang',
                'image' => 'https://i.pinimg.com/736x/6b/0e/49/6b0e4913e0ad120776bb65757180ad84.jpg',
                'harga' => 15000,
                'deskripsi' => 'Sate ayam dengan bumbu kacang khas.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'streetfood_id' => 2, // Mengacu ke streetfood_id 'Sate Ayam'
                'nama' => 'Sate Ayam Bumbu Manis Pedas',
                'image' => 'https://i.pinimg.com/1200x/4f/5b/45/4f5b45ed60618dd20eecb7b6270fc791.jpg',
                'harga' => 16000,
                'deskripsi' => 'Sate ayam dengan perpaduan bumbu manis dan pedas.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'streetfood_id' => 3, // Mengacu ke streetfood_id 'Nasi Goreng'
                'nama' => 'Nasi Goreng kambing',
                'image' => 'https://i.pinimg.com/1200x/8e/11/0f/8e110fcc08a475c17115ea44683b31ce.jpg',
                'harga' => 30000,
                'deskripsi' => 'Nasi goreng dengan tambahan daging kambing.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
             [
                'streetfood_id' => 3, // Mengacu ke streetfood_id 'Nasi Goreng'
                'nama' => 'Nasi Goreng Spesial',
                'image' => 'https://i.pinimg.com/1200x/ae/ff/97/aeff973dfe011768664716adfccd2ef0.jpg',
                'harga' => 25000,
                'deskripsi' => 'Nasi goreng dengan tambahan telur dan ayam.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
