<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataObatTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('data_obat')->insert([
            [
                'nama_obat' => 'Paracetamol',
                'kandungan' => 'Paracetamol 500mg',
                'id_kategori' => '1',
                'stock' => 100,
                'harga' => 5000.00,
            ],
            [
                'nama_obat' => 'Ibuprofen',
                'kandungan' => 'Ibuprofen 200mg',
                'id_kategori' => '1',
                'stock' => 150,
                'harga' => 7000.00,
            ],
        ]);
    }
}
