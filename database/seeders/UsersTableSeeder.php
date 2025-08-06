<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            [
                'username' => '1',
                'password' => '1', // Jangan lupa untuk mengenkripsi password
                'role' => 'resepsionist',
                'id_profile' => 1,
            ],
            [
                'username' => '2',
                'password' => '2',
                'role' => 'dokter',
                'id_profile' => 2,
            ],
            [
                'username' => '3',
                'password' => '3',
                'role' => 'admin',
                'id_profile' => 3,
            ],
            [
                'username' => '4',
                'password' => '4',
                'role' => 'apoteker',
                'id_profile' => 4,
            ],
            [
                'username' => '5',
                'password' => '5',
                'role' => 'dokter',
                'id_profile' => 5,
            ],
            [
                'username' => '6',
                'password' => '6',
                'role' => 'dokter',
                'id_profile' => 6,
            ],
        ]);
    }
}
