<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MoodEntry;
use App\Models\PersonalityQuiz;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic Statistics
        $totalUsers = User::count();
        $totalMoodEntries = MoodEntry::count();
        $totalQuizzes = PersonalityQuiz::count();
        $activeUsers = User::where('created_at', '>=', Carbon::now()->subDays(30))->count();

        // Recent Users
        $recentUsers = User::latest()->take(5)->get();

        // Mood Statistics (Last 30 days)
        $moodStats = MoodEntry::where('created_at', '>=', Carbon::now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, AVG(mood_level) as avg_mood, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Personality Type Distribution
        $personalityStats = PersonalityQuiz::selectRaw('result_type, COUNT(*) as count')
            ->groupBy('result_type')
            ->orderBy('count', 'desc')
            ->get();

        // Mood Level Distribution (Last 30 days)
        $moodLevelStats = MoodEntry::where('created_at', '>=', Carbon::now()->subDays(30))
            ->selectRaw('mood_level, COUNT(*) as count')
            ->groupBy('mood_level')
            ->orderBy('mood_level')
            ->get();

        // Daily Mood Entries (Last 7 days)
        $dailyMoodEntries = MoodEntry::where('created_at', '>=', Carbon::now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard.index', compact(
            'totalUsers',
            'totalMoodEntries',
            'totalQuizzes',
            'activeUsers',
            'recentUsers',
            'moodStats',
            'personalityStats',
            'moodLevelStats',
            'dailyMoodEntries'
        ));
    }
}