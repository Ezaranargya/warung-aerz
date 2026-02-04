<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    User::create([
        'name' => 'Super Admin',
        'email' => 'superadmin@warung.com',
        'password' => bcrypt('password'),
        'role' => 'super_admin',
    ]);

    User::create([
        'name' => 'Admin',
        'email' => 'admin@warung.com',
        'password' => bcrypt('password'),
        'role' => 'admin',
    ]);

    User::create([
        'name' => 'Operator',
        'email' => 'operator@warung.com',
        'password' => bcrypt('password'),
        'role' => 'operator',
    ]);
}
}
