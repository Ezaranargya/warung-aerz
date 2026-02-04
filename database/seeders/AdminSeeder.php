<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin
        User::updateOrCreate(
            ['email' => 'superadmin@warungaerz.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('superadmin123'),
                'role' => User::ROLE_SUPER_ADMIN,
                'is_active' => true,
                'wallet_balance' => 0,
            ]
        );

        // 2. Admin
        User::updateOrCreate(
            ['email' => 'admin@warungaerz.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'wallet_balance' => 0,
            ]
        );

        // 3. Operator (Customer/User)
        User::updateOrCreate(
            ['email' => 'operator@warungaerz.com'],
            [
                'name' => 'Operator',
                'password' => Hash::make('operator123'),
                'role' => User::ROLE_OPERATOR,
                'is_active' => true,
                'wallet_balance' => 100000,
            ]
        );

        $this->command->info('✅ Users berhasil dibuat!');
        $this->command->line('');
        $this->command->info('📧 Super Admin: superadmin@warungaerz.com / superadmin123');
        $this->command->info('📧 Admin: admin@warungaerz.com / admin123');
        $this->command->info('📧 Operator: operator@warungaerz.com / operator123');
    }
}
