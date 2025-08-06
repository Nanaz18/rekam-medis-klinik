<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfilesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('profiles')->insert([
            [
                'nama' => 'nazra',
                'alamat' => 'Jl. Sehat No. 1',
                'tanggal_lahir' => '1980-05-15',
                'spesialis' => 'umum',
            ],
            [
                'nama' => 'nazra2',
                'alamat' => 'Jl. Sehat No. 2',
                'tanggal_lahir' => '1985-06-20',
                'spesialis' => 'umum',
            ],
            [
                'nama' => 'nazra3',
                'alamat' => 'Jl. Sehat No. 2',
                'tanggal_lahir' => '1985-06-20',
                'spesialis' => 'umum',
            ],
            [
                'nama' => 'nazra4',
                'alamat' => 'Jl. Sehat No. 2',
                'tanggal_lahir' => '1985-06-20',
                'spesialis' => 'umum',
            ],
            [
                'nama' => 'nazra5',
                'alamat' => 'Jl. Sehat No. 2',
                'tanggal_lahir' => '1985-06-20',
                'spesialis' => 'umum',
            ],
            [
                'nama' => 'nazra6',
                'alamat' => 'Jl. Sehat No. 2',
                'tanggal_lahir' => '1985-06-20',
                'spesialis' => 'terapi',
            ],
        ]);
    }
}
