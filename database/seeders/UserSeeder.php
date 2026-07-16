<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $userRole = Role::where('name', 'user')->first();

        User::firstOrCreate(
            ['email' => 'admin@grandhotel.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'phone' => '081234567890',
                'address' => 'Jl. Sudirman No. 123, Surabaya',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'isma@grandhotel.com'],
            [
                'name' => 'Nur Ismas',
                'password' => Hash::make('password123'),
                'role_id' => $userRole->id,
                'phone' => '081298765432',
                'address' => 'Jl. Mawar No. 45, Surabaya',
                'email_verified_at' => now(),
            ]
        );

        // Beberapa user tambahan pakai factory
        User::factory(10)->create(['role_id' => $userRole->id]);
    }
}