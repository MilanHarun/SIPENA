<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIPENA') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen bg-gradient-to-br from-violet-50 to-purple-50 flex items-center justify-center p-6">
        <div class="w-full max-w-4xl">
            <!-- Header -->
            <header class="flex justify-center mb-8">
                @auth
                    <nav class="flex items-center gap-4">
                        <a href="{{ url('/dashboard') }}" class="inline-block px-5 py-1.5 bg-white hover:bg-gray-50 border border-violet-200 rounded-lg text-violet-700 hover:text-violet-800 text-sm font-medium transition">
                            Dashboard
                        </a>
                    </nav>
                @else
                    <nav class="flex items-center gap-4">
                        <a href="{{ route('login') }}" class="inline-block px-5 py-1.5 bg-violet-600 hover:bg-violet-700 text-white rounded-lg text-sm font-medium transition">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-block px-5 py-1.5 bg-white hover:bg-gray-50 border border-violet-200 rounded-lg text-violet-700 hover:text-violet-800 text-sm font-medium transition">
                                Daftar
                            </a>
                        @endif
                    </nav>
                @endauth
            </header>

            <!-- Main Content -->
            <main class="text-center">
                <div class="mb-8">
                    <img src="/images/sipena.png" alt="SIPENA" class="w-32 h-32 rounded-full mx-auto mb-6 shadow-lg">
                    <h1 class="text-4xl font-bold text-violet-800 mb-4">Selamat Datang di SIPENA</h1>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Sistem Penilaian Kepribadian dan Mood yang membantu Anda memahami diri sendiri dengan lebih baik
                    </p>
                </div>

                <!-- Features -->
                <div class="grid md:grid-cols-2 gap-8 mb-8">
                    <div class="bg-white rounded-2xl p-8 shadow-lg border border-violet-100">
                        <div class="w-16 h-16 bg-gradient-to-r from-violet-500 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Kuis Kepribadian</h3>
                        <p class="text-gray-600">
                            Temukan tipe kepribadian Anda melalui tes yang komprehensif dengan analisis yang akurat dan mendalam.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-lg border border-violet-100">
                        <div class="w-16 h-16 bg-gradient-to-r from-rose-500 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Tracking Mood</h3>
                        <p class="text-gray-600">
                            Catat dan pantau suasana hati Anda setiap hari untuk memahami pola emosi dan kesehatan mental.
                        </p>
                    </div>
                </div>

                <!-- CTA -->
                <div class="text-center">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-block bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white font-bold py-4 px-8 rounded-xl transition duration-200 shadow-lg hover:shadow-xl">
                            Masuk ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-block bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white font-bold py-4 px-8 rounded-xl transition duration-200 shadow-lg hover:shadow-xl">
                            Mulai Sekarang
                        </a>
                    @endauth
                </div>
            </main>
        </div>
    </div>
</body>
</html>