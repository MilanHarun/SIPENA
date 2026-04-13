<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuis Kepribadian - SIPENA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-50 to-blue-50 min-h-screen">
    <div class="container mx-auto px-4 py-6 max-w-3xl">
        <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl sm:text-3xl font-bold text-purple-700">Kuis Kepribadian</h1>
                <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700 text-sm font-medium flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Dashboard
                </a>
            </div>
            <p class="text-center text-gray-500 mb-6">Jawab pertanyaan berikut untuk mengetahui tipe kepribadian Anda</p>

            <form action="{{ route('quiz.submit') }}" method="POST" class="space-y-6">
                @csrf
                
                @foreach($questions as $index => $question)
                <div class="bg-gray-50 rounded-lg p-5 sm:p-6">
                    <p class="font-semibold text-gray-800 mb-4">{{ $index + 1 }}. {{ $question->question_text }}</p>
                    <div class="space-y-3">
                        @php $opts = is_array($question->options) ? $question->options : json_decode($question->options, true); @endphp
                        @foreach($opts as $key => $option)
                        <label class="flex items-center p-3 rounded-lg border border-gray-200 cursor-pointer hover:bg-purple-50 hover:border-purple-300 transition">
                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option['value'] }}" class="w-4 h-4 text-purple-600" required>
                            <span class="ml-3 text-gray-700">{{ $option['text'] }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endforeach

                <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-4 rounded-xl transition duration-200 text-lg">
                    Lihat Hasil
                </button>
            </form>
        </div>
    </div>
</body>
</html>