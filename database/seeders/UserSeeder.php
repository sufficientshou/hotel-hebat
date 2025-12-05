<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);


        User::create([
            'name' => 'resepsionis',
            'email' => 'receptionist@example.com',
            'password' => bcrypt('password'),
            'role' => 'resepsionis',
        ]);


        User::create([
            'name' => 'Fajar Abdilah',
            'email' => 'guest@example.com',
            'password' => bcrypt('password'),
            'role' => 'tamu',
        ]);
    }
}
