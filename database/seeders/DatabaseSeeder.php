<?php

namespace Database\Seeders;

use App\Models\AIProvider;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::updateOrCreate(
            ['email' => 'admin@prdforge.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create Regular User
        User::updateOrCreate(
            ['email' => 'user@prdforge.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        // Create Mock AI Provider
        AIProvider::updateOrCreate(
            ['driver' => 'mock'],
            [
                'name' => 'Mock AI (Local Testing)',
                'is_active' => true,
                'default_model' => 'mock-model',
            ]
        );
    }
}
