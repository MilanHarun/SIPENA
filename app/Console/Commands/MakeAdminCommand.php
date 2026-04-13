<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdminCommand extends Command
{
    protected $signature = 'user:make-admin {email}';
    protected $description = 'Make a user an admin';

    public function handle()
    {
        $email = $this->argument('email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User dengan email {$email} tidak ditemukan");
            return 1;
        }

        $user->update(['role' => 'admin']);
        $this->info("User {$email} berhasil dijadikan admin ✓");
        return 0;
    }
}
