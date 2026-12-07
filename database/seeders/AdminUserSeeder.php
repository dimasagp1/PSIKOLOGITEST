<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@kraeplin.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'hr@kraeplin.test'],
            [
                'name' => 'HR Manager',
                'password' => Hash::make('password123'),
                'role' => 'hr',
                'email_verified_at' => now(),
            ]
        );
    }
}
