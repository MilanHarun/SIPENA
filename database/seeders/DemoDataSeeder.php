<?php

namespace Database\Seeders;

use App\Models\MoodEntry;
use App\Models\PersonalityQuiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Get all users
        $users = User::all();

        if ($users->isEmpty()) {
            return; // No users to seed data for
        }

        $moods = ['Senang', 'Netral', 'Sedih', 'Bersemangat', 'Lelah', 'Cemas'];

        // Seed mood entries for the last 30 days
        foreach ($users as $user) {
            for ($i = 0; $i < 30; $i++) {
                $date = Carbon::now()->subDays($i);

                // Random chance to have mood entry (70% chance)
                if (rand(1, 10) <= 7) {
                    MoodEntry::create([
                        'user_id' => $user->id,
                        'mood' => $moods[array_rand($moods)],
                        'mood_level' => rand(1, 10),
                        'notes' => rand(1, 5) === 1 ? 'Hari yang menarik hari ini!' : null,
                        'created_at' => $date,
                        'updated_at' => $date,
                    ]);
                }
            }
        }

        // Seed personality quizzes for some users
        $personalityTypes = [
            'Visionary Leader',
            'Creative Thinker',
            'Balanced Mediator',
            'Practical Doer'
        ];

        $descriptions = [
            'Visionary Leader' => 'Anda memiliki kemampuan kepemimpinan yang luar biasa.',
            'Creative Thinker' => 'Anda adalah individu yang sangat kreatif dan inovatif.',
            'Balanced Mediator' => 'Anda adalah jembatan yang menyatukan berbagai pihak.',
            'Practical Doer' => 'Anda adalah orang yang praktis dan berorientasi pada hasil.',
        ];

        foreach ($users as $user) {
            // 60% chance user has taken quiz
            if (rand(1, 10) <= 6) {
                $type = $personalityTypes[array_rand($personalityTypes)];
                $score = rand(20, 50);

                PersonalityQuiz::create([
                    'user_id' => $user->id,
                    'result_type' => $type,
                    'result_description' => $descriptions[$type],
                    'score' => $score,
                    'created_at' => Carbon::now()->subDays(rand(1, 30)),
                ]);
            }
        }
    }
}
