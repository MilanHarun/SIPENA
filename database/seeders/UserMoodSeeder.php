<?php

namespace Database\Seeders;

use App\Models\MoodEntry;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class UserMoodSeeder extends Seeder
{
    public function run(): void
    {
        // Find user by email (ganti dengan email user yang ingin diberi data mood)
        $user = User::where('email', 's@gmal.com')->first();

        if (!$user) {
            $this->command->error('User dengan email s@gmal.com tidak ditemukan!');
            return;
        }

        $moods = ['Senang', 'Netral', 'Sedih', 'Bersemangat', 'Lelah', 'Cemas'];

        // Generate mood entries for the last 30 days
        for ($i = 0; $i < 30; $i++) {
            $date = Carbon::now()->subDays($i);

            // 70% chance to have mood entry
            if (rand(1, 10) <= 7) {
                $moodType = $moods[array_rand($moods)];

                // Generate mood level based on mood type
                $moodLevel = match($moodType) {
                    'Senang' => rand(7, 10),
                    'Bersemangat' => rand(8, 10),
                    'Netral' => rand(4, 7),
                    'Lelah' => rand(3, 6),
                    'Sedih' => rand(1, 4),
                    'Cemas' => rand(2, 5),
                    default => rand(1, 10)
                };

                // Sometimes add notes
                $notes = null;
                if (rand(1, 5) === 1) {
                    $notes = match($moodType) {
                        'Senang' => ['Hari yang indah!', 'Senang bisa bertemu teman', 'Pekerjaan lancar hari ini'][array_rand(['Hari yang indah!', 'Senang bisa bertemu teman', 'Pekerjaan lancar hari ini'])],
                        'Bersemangat' => ['Siap menghadapi hari ini!', 'Banyak ide baru', 'Energi penuh'][array_rand(['Siap menghadapi hari ini!', 'Banyak ide baru', 'Energi penuh'])],
                        'Sedih' => ['Hari yang berat', 'Butuh istirahat', 'Sedikit down hari ini'][array_rand(['Hari yang berat', 'Butuh istirahat', 'Sedikit down hari ini'])],
                        'Cemas' => ['Banyak pikiran hari ini', 'Sedikit khawatir', 'Perlu tenang'][array_rand(['Banyak pikiran hari ini', 'Sedikit khawatir', 'Perlu tenang'])],
                        default => 'Hari yang cukup menarik'
                    };
                }

                MoodEntry::create([
                    'user_id' => $user->id,
                    'mood' => $moodType,
                    'mood_level' => $moodLevel,
                    'notes' => $notes,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
            }
        }

        $this->command->info("✅ Berhasil menambahkan data mood untuk user {$user->name} ({$user->email})");
    }
}
