<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'ramaadmin',
            'email' => 'ramaadmin@gmail.com',
            'email_verified_at' => now(),
            'role' => 1,
            'password' => bcrypt('password')
        ]);
        User::create([
            'name' => 'ramastaf',
            'email' => 'ramastaf@gmail.com',
            'email_verified_at' => now(),
            'role' => 2,
            'password' => bcrypt('password')
        ]);
        User::create([
            'name' => 'ramamanager',
            'email' => 'ramamanager@gmail.com',
            'email_verified_at' => now(),
            'role' => 3,
            'password' => bcrypt('password')
        ]);
    }
}
