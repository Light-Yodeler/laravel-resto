<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = [
            ['role_name' => 'admin'],
            ['role_name' => 'staf'],
            ['role_name' => 'manager'],
        ];

        foreach ($role as $r) {
            Role::firstOrCreate(['role_name' => $r['role_name']], $r);
        }
    }
}
