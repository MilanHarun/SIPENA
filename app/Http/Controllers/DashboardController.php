<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        $latestMood = $user->moodEntries()->latest()->first();
        $latestQuiz = $user->personalityQuizzes()->latest()->first();
        $recentMoods = $user->moodEntries()->latest()->take(7)->get();

        // Mood Trend Data (Last 30 days for line chart)
        $moodTrendData = $user->moodEntries()
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, AVG(mood_level) as avg_mood, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Mood Distribution Data (Last 30 days)
        $moodDistribution = $user->moodEntries()
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->selectRaw('mood_level, COUNT(*) as count')
            ->groupBy('mood_level')
            ->orderBy('mood_level')
            ->get();

        // Mood Type Distribution (Last 30 days)
        $moodTypeDistribution = $user->moodEntries()
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->selectRaw('mood, COUNT(*) as count')
            ->groupBy('mood')
            ->orderBy('count', 'desc')
            ->get();

        // Streak Calculation
        $currentStreak = $this->calculateMoodStreak($user);
        $longestStreak = $this->calculateLongestStreak($user);

        // Weekly Mood Average (Last 4 weeks)
        $weeklyMoodAvg = [];
        for ($i = 3; $i >= 0; $i--) {
            $startOfWeek = Carbon::now()->startOfWeek()->subWeeks($i);
            $endOfWeek = $startOfWeek->copy()->endOfWeek();

            $avg = $user->moodEntries()
                ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                ->avg('mood_level');

            $weeklyMoodAvg[] = [
                'week' => $startOfWeek->format('M d'),
                'avg' => round($avg ?? 0, 1)
            ];
        }

        return view('dashboard', compact(
            'latestMood',
            'latestQuiz',
            'recentMoods',
            'moodTrendData',
            'moodDistribution',
            'moodTypeDistribution',
            'currentStreak',
            'longestStreak',
            'weeklyMoodAvg'
        ));
    }

    private function calculateMoodStreak($user)
    {
        $today = Carbon::today();
        $streak = 0;

        for ($i = 0; $i < 365; $i++) { // Check up to a year back
            $date = $today->copy()->subDays($i);
            $hasEntry = $user->moodEntries()
                ->whereDate('created_at', $date)
                ->exists();

            if ($hasEntry) {
                $streak++;
            } else {
                break;
            }
        }

        return $streak;
    }

    private function calculateLongestStreak($user)
    {
        $entries = $user->moodEntries()
            ->orderBy('created_at')
            ->pluck('created_at')
            ->map(function ($date) {
                return $date->format('Y-m-d');
            })
            ->unique()
            ->sort()
            ->values();

        if ($entries->isEmpty()) {
            return 0;
        }

        $longestStreak = 1;
        $currentStreak = 1;

        for ($i = 1; $i < $entries->count(); $i++) {
            $currentDate = Carbon::createFromFormat('Y-m-d', $entries[$i]);
            $previousDate = Carbon::createFromFormat('Y-m-d', $entries[$i - 1]);

            if ($currentDate->diffInDays($previousDate) === 1) {
                $currentStreak++;
                $longestStreak = max($longestStreak, $currentStreak);
            } else {
                $currentStreak = 1;
            }
        }

        return $longestStreak;
    }
}