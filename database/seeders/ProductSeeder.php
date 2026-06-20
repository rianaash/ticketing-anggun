<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
    [
        'name' => 'Kolam Renang',
        'description' => 'Kolam renang dengan berbagai fasilitas menarik untuk keluarga.',
        'price' => 50000,
        'category_id' => 1,
        'stock' => 100
    ],
    [
        'name' => 'Tiket Masuk Ragunan',
        'description' => 'Tiket masuk untuk kebun binatang Ragunan, tempat yang menyenangkan untuk melihat berbagai jenis hewan.',
        'price' => 40000,
        'category_id' => 2,
        'stock' => 50
    ],
    [
        'name' => 'Camilan',
        'description' => 'Berbagai jenis camilan lezat untuk menemani waktu bersantai Anda.',
        'price' => 20000,
        'category_id' => 3,
        'stock' => 200
    ],
    [
        'name' => 'Minuman',
        'description' => 'Minuman segar untuk menemani waktu bersantai Anda.',
        'price' => 15000,
        'category_id' => 3,
        'stock' => 150
    ],
]);
    }
}
