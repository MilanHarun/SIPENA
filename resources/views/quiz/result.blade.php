<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Kuis Kepribadian - SIPENA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-50 to-blue-50 min-h-screen">
    <div class="container mx-auto px-4 py-6 max-w-3xl">
        <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-8 text-center">
            <div class="flex justify-between items-center mb-6">
                <div></div>
                <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700 text-sm font-medium flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Dashboard
                </a>
            </div>

            <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <h1 class="text-2xl sm:text-3xl font-bold text-purple-700 mb-2">Hasil Kuis Kepribadian</h1>
            <p class="text-gray-500 mb-6">Berikut adalah hasil analisis kepribadian Anda</p>

            <div class="bg-gradient-to-r from-purple-500 to-blue-500 rounded-xl p-1 mb-6">
                <div class="bg-white rounded-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">{{ $quiz->result_type }}</h2>
                    <p class="text-gray-600 leading-relaxed">{{ $quiz->result_description }}</p>
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <span class="text-sm text-gray-500">Skor: </span>
                        <span class="font-bold text-purple-600">{{ $quiz->score }} / 150</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 justify-center mb-6">
                <a href="{{ route('export.quiz.html', $quiz) }}" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg transition inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Download HTML
                </a>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('quiz.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 px-6 rounded-lg transition">
                    Kembali ke Kuis
                </a>
                <a href="{{ route('dashboard') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                    ke Dashboard
                </a>
            </div>
        </div>
    </div>
</body>
</html>
