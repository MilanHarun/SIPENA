<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class FixUserRolesSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure s@gmal.com is user, not admin
        $user = User::where('email', 's@gmal.com')->first();
        if ($user) {
            $user->update(['role' => 'user']);
            $this->command->info("✅ User {$user->name} (s@gmal.com) role set to: user");
        }

        // Ensure admin@sipena.com is admin
        $admin = User::where('email', 'admin@sipena.com')->first();
        if ($admin) {
            $admin->update(['role' => 'admin']);
            $this->command->info("✅ User {$admin->name} (admin@sipena.com) role set to: admin");
        }

        // List all users and their roles
        $users = User::all(['id', 'name', 'email', 'role']);
        $this->command->info("\n📋 Daftar User dan Role:");
        foreach ($users as $u) {
            $this->command->info("  {$u->email} → {$u->role}");
        }
    }
}