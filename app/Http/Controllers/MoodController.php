<?php

namespace App\Http\Controllers;

use App\Models\MoodEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MoodController extends Controller
{
    public function index()
    {
        $moods = MoodEntry::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('mood.index', compact('moods'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mood' => 'required|string',
            'mood_level' => 'required|integer|between:1,10',
            'notes' => 'nullable|string',
        ]);

        MoodEntry::create([
            'user_id' => Auth::id(),
            'mood' => $validated['mood'],
            'mood_level' => $validated['mood_level'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('dashboard')->with('success', 'Mood berhasil disimpan!');
    }

    public function create()
    {
        return view('mood.create');
    }
}