<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user if not exists (with old timestamp to not interfere with recent users)
        $admin = User::firstOrCreate(
            ['email' => 'admin@sipena.com'],
            [
                'name' => 'Admin SIPENA',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
                'created_at' => Carbon::now()->subDays(60), // Make it old so it doesn't appear in recent users
            ]
        );

        // Make sure admin has admin role
        $admin->update(['role' => 'admin']);

        // Create some regular users for demo (with old timestamps)
        $users = [
            ['name' => 'John Doe', 'email' => 'john@example.com'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com'],
            ['name' => 'Bob Wilson', 'email' => 'bob@example.com'],
            ['name' => 'Alice Brown', 'email' => 'alice@example.com'],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('password'),
                    'role' => 'user',
                    'email_verified_at' => now(),
                    'created_at' => Carbon::now()->subDays(rand(45, 55)), // Random old dates
                ]
            );
        }
    }
}
