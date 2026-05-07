<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\PersonalityQuiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function index()
    {
        $questions = Question::where('category', 'personality')->get();
        if ($questions->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Belum ada pertanyaan kuis. Silakan hubungi administrator.');
        }
        // Shuffle pertanyaan
        $questions = $questions->shuffle()->values();
        return view('quiz.index', compact('questions'));
    }

    public function submit(Request $request)
    {
        $answers = $request->input('answers', []);
        $score = array_sum($answers);

        $resultType = $this->getPersonalityType($score);
        $resultDescription = $this->getPersonalityDescription($resultType);

        $quiz = PersonalityQuiz::create([
            'user_id' => Auth::id(),
            'result_type' => $resultType,
            'result_description' => $resultDescription,
            'score' => $score,
        ]);

        return view('quiz.result', compact('quiz'));
    }

    private function getPersonalityType($score)
    {
        if ($score >= 120) return 'Visionary Leader';
        if ($score >= 90) return 'Creative Thinker';
        if ($score >= 60) return 'Balanced Mediator';
        return 'Practical Doer';
    }

    private function getPersonalityDescription($type)
    {
        $descriptions = [
            'Visionary Leader' => 'Anda memiliki kemampuan kepemimpinan yang luar biasa. Anda visioner, berani mengambil keputusan, dan mampu menginspirasi orang lain untuk mencapai tujuan bersama.',
            'Creative Thinker' => 'Anda adalah individu yang sangat kreatif dan inovatif. Anda suka berpikir di luar kotak dan mencari solusi baru untuk setiap masalah.',
            'Balanced Mediator' => 'Anda adalah jembatan yang menyatukan berbagai pihak. Anda tenang, pengertian, dan memiliki kemampuan untuk memahami perspektif orang lain.',
            'Practical Doer' => 'Anda adalah orang yang praktis dan berorientasi pada hasil. Anda dapat diandalkan untuk menyelesaikan tugas dengan efisien dan tepat waktu.',
        ];
        return $descriptions[$type] ?? '';
    }
}
