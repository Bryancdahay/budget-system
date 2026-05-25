<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('Admin@1234'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'auditor@gmail.com'],
            [
                'name' => 'Auditor User',
                'username' => 'auditor',
                'password' => Hash::make('Auditor@1234'),
                'role' => 'auditor',
            ]
        );
    }
}
