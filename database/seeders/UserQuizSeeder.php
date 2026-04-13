<?php

namespace Database\Seeders;

use App\Models\PersonalityQuiz;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserQuizSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 's@gmal.com')->first();

        if (!$user) {
            $this->command->error('User dengan email s@gmal.com tidak ditemukan!');
            return;
        }

        // Check if user already has quiz
        if (PersonalityQuiz::where('user_id', $user->id)->exists()) {
            $this->command->info("User {$user->name} sudah memiliki personality quiz.");
            return;
        }

        $personalityTypes = [
            'Visionary Leader',
            'Creative Thinker',
            'Balanced Mediator',
            'Practical Doer'
        ];

        $descriptions = [
            'Visionary Leader' => 'Anda memiliki kemampuan kepemimpinan yang luar biasa. Anda visioner, berani mengambil keputusan, dan mampu menginspirasi orang lain untuk mencapai tujuan bersama.',
            'Creative Thinker' => 'Anda adalah individu yang sangat kreatif dan inovatif. Anda suka berpikir di luar kotak dan mencari solusi baru untuk setiap masalah.',
            'Balanced Mediator' => 'Anda adalah jembatan yang menyatukan berbagai pihak. Anda tenang, pengertian, dan memiliki kemampuan untuk memahami perspektif orang lain.',
            'Practical Doer' => 'Anda adalah orang yang praktis dan berorientasi pada hasil. Anda dapat diandalkan untuk menyelesaikan tugas dengan efisien dan tepat waktu.',
        ];

        $type = $personalityTypes[array_rand($personalityTypes)];
        $score = rand(25, 45);

        PersonalityQuiz::create([
            'user_id' => $user->id,
            'result_type' => $type,
            'result_description' => $descriptions[$type],
            'score' => $score,
        ]);

        $this->command->info("✅ Berhasil menambahkan personality quiz untuk user {$user->name}: {$type}");
    }
}
