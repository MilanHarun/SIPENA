<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'make:admin {email?}';
    protected $description = 'Make a user admin by email';

    public function handle()
    {
        $email = $this->argument('email');

        if (!$email) {
            $this->info('Daftar User yang ada:');
            $users = User::all(['id', 'name', 'email', 'role', 'created_at']);
            $this->table(['ID', 'Name', 'Email', 'Role', 'Created At'], $users->toArray());

            $email = $this->ask('Masukkan email user yang ingin dijadikan admin:');
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User dengan email {$email} tidak ditemukan!");
            return;
        }

        $user->update(['role' => 'admin']);
        $this->info("✅ User {$user->name} ({$user->email}) berhasil dijadikan admin!");

        return Command::SUCCESS;
    }
}
