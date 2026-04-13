<?php

namespace App\Http\Controllers;

use App\Models\MoodEntry;
use App\Models\PersonalityQuiz;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function quizPdf(PersonalityQuiz $quiz) // Actually exports HTML
    {
        // Ensure user owns this quiz
        if ($quiz->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access to quiz data.');
        }

        $data = [
            'quiz' => $quiz,
            'user' => auth()->user(),
            'date' => $quiz->created_at->format('d F Y, H:i'),
        ];

        // Generate PDF content
        $html = view('exports.quiz-pdf', $data)->render();

        // Use simple file output instead of DOMPDF for now
        $filename = 'hasil-kuis-' . auth()->user()->name . '-' . $quiz->created_at->format('Y-m-d') . '.html';

        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function moodExcel(Request $request)
    {
        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        // Validate dates
        try {
            $start = \Carbon\Carbon::createFromFormat('Y-m-d', $startDate);
            $end = \Carbon\Carbon::createFromFormat('Y-m-d', $endDate);

            if ($start->gt($end)) {
                return redirect()->back()->with('error', 'Tanggal mulai tidak boleh lebih besar dari tanggal akhir.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Format tanggal tidak valid.');
        }

        // Get mood entries
        $moodEntries = MoodEntry::where('user_id', auth()->id())
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        // Create CSV content
        $filename = 'riwayat-mood-' . auth()->user()->name . '-' . $startDate . '-to-' . $endDate . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($moodEntries) {
            $file = fopen('php://output', 'w');

            // CSV headers
            fputcsv($file, ['Tanggal', 'Waktu', 'Mood', 'Level Mood (1-10)', 'Catatan', 'Dibuat Pada']);

            // CSV data
            foreach ($moodEntries as $entry) {
                fputcsv($file, [
                    $entry->created_at->format('d/m/Y'),
                    $entry->created_at->format('H:i'),
                    $entry->mood,
                    $entry->mood_level,
                    $entry->notes ?? '-',
                    $entry->created_at->format('d F Y, H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function dashboardSummaryPdf() // Actually exports HTML
    {
        $user = auth()->user();

        // Gather all dashboard data
        $latestMood = $user->moodEntries()->latest()->first();
        $latestQuiz = $user->personalityQuizzes()->latest()->first();
        $recentMoods = $user->moodEntries()->latest()->take(7)->get();

        // Mood statistics (last 30 days)
        $moodTrendData = $user->moodEntries()
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, AVG(mood_level) as avg_mood, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Streak calculations
        $currentStreak = $this->calculateMoodStreak($user);
        $longestStreak = $this->calculateLongestStreak($user);

        $data = [
            'user' => $user,
            'latestMood' => $latestMood,
            'latestQuiz' => $latestQuiz,
            'recentMoods' => $recentMoods,
            'moodTrendData' => $moodTrendData,
            'currentStreak' => $currentStreak,
            'longestStreak' => $longestStreak,
            'generated_at' => now()->format('d F Y, H:i'),
        ];

        // Generate HTML content (PDF alternative)
        $html = view('exports.dashboard-summary-pdf', $data)->render();

        $filename = 'dashboard-summary-' . auth()->user()->name . '-' . now()->format('Y-m-d') . '.html';

        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    private function calculateMoodStreak($user)
    {
        $today = now()->toDateString();
        $streak = 0;

        for ($i = 0; $i < 365; $i++) {
            $date = now()->subDays($i)->toDateString();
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
            $currentDate = \Carbon\Carbon::createFromFormat('Y-m-d', $entries[$i]);
            $previousDate = \Carbon\Carbon::createFromFormat('Y-m-d', $entries[$i - 1]);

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