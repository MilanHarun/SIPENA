<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Selamat Datang, {{ Auth::user()->name }}!</h3>
                        <p class="text-gray-600">Sistem Penilaian Kepribadian dan Mood</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('export.dashboard.html') }}"
                           class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition duration-200 shadow-sm hover:shadow-md">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Export HTML
                        </a>
                        <a href="{{ route('export.mood.csv') }}"
                           class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition duration-200 shadow-sm hover:shadow-md">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Export CSV
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
                @php
                $quizColors = [
                    'Visionary Leader' => ['from' => 'from-indigo-500', 'to' => 'to-indigo-700', 'text' => 'text-indigo-100'],
                    'Creative Thinker' => ['from' => 'from-amber-500', 'to' => 'to-amber-700', 'text' => 'text-amber-100'],
                    'Balanced Mediator' => ['from' => 'from-emerald-500', 'to' => 'to-emerald-700', 'text' => 'text-emerald-100'],
                    'Practical Doer' => ['from' => 'from-orange-500', 'to' => 'to-orange-700', 'text' => 'text-orange-100'],
                ];
                $quizColor = $latestQuiz ? $quizColors[$latestQuiz->result_type] ?? $quizColors['Practical Doer'] : ['from' => 'from-violet-500', 'to' => 'to-violet-700', 'text' => 'text-violet-100'];
                @endphp
                <a href="{{ route('quiz.index') }}" class="block p-6 bg-gradient-to-br {{ $quizColor['from'] }} {{ $quizColor['to'] }} rounded-xl text-white hover:opacity-90 transition shadow-lg">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-white/20 rounded-lg">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold">Kuis Kepribadian</h4>
                            <p class="{{ $quizColor['text'] }} text-sm">Tes untuk mengetahui tipe kepribadian Anda</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('mood.index') }}" class="block p-6 bg-gradient-to-br from-rose-500 to-pink-600 rounded-xl text-white hover:opacity-90 transition shadow-lg">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-white/20 rounded-lg">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold">Catat Mood</h4>
                            <p class="text-rose-100 text-sm">Catat suasana hati harian Anda</p>
                        </div>
                    </div>
                </a>
            </div>

            @if($latestQuiz)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Hasil Kuis Kepribadian Terakhir
                </h3>
                <div class="bg-purple-50 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xl font-bold text-purple-700">{{ $latestQuiz->result_type }}</p>
                            <p class="text-gray-600 text-sm mt-1">{{ Str::limit($latestQuiz->result_description, 100) }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-3xl font-bold text-purple-600">{{ $latestQuiz->score }}</span>
                            <span class="text-gray-500 text-sm">/ 150</span>
                        </div>
                    </div>
                    <p class="text-gray-500 text-xs mt-2">Diambil: {{ $latestQuiz->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
            @else
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Hasil Kuis Kepribadian</h3>
                <p class="text-gray-500">Anda belum mengikuti kuis kepribadian.</p>
                <a href="{{ route('quiz.index') }}" class="inline-block mt-3 text-purple-600 hover:text-purple-700 font-medium">Mulai Kuis Sekarang →</a>
            </div>
            @endif

            @if($latestMood)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Mood Terbaru
                </h3>
                <div class="bg-green-50 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xl font-bold text-green-700">{{ $latestMood->mood }}</p>
                            @if($latestMood->notes)
                            <p class="text-gray-600 text-sm mt-1">{{ $latestMood->notes }}</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <span class="text-3xl font-bold text-green-600">{{ $latestMood->mood_level }}</span>
                            <span class="text-gray-500 text-sm">/ 10</span>
                        </div>
                    </div>
                    <p class="text-gray-500 text-xs mt-2">Dicatat: {{ $latestMood->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
            @else
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Mood Terbaru</h3>
                <p class="text-gray-500">Anda belum mencatat mood apapun.</p>
                <a href="{{ route('mood.index') }}" class="inline-block mt-3 text-green-600 hover:text-green-700 font-medium">Catat Mood Sekarang →</a>
            </div>
            @endif

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Current Streak -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-gradient-to-r from-green-500 to-teal-500 rounded-full">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Streak Saat Ini</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $currentStreak }}</p>
                            <p class="text-xs text-gray-500">{{ $currentStreak === 1 ? 'hari' : 'hari berturut-turut' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Longest Streak -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Streak Terpanjang</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $longestStreak }}</p>
                            <p class="text-xs text-gray-500">{{ $longestStreak === 1 ? 'hari' : 'hari berturut-turut' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Total Mood Entries -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10m0 0l-2-2m2 2l2-2m6-6v2a2 2 0 01-2 2H8a2 2 0 01-2-2v-2m8 0H8"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Entries</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $recentMoods->count() }}</p>
                            <p class="text-xs text-gray-500">dalam 7 hari terakhir</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Mood Trend Chart -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Trend Mood (30 Hari Terakhir)
                    </h3>
                    <canvas id="userMoodTrendChart" width="400" height="200"></canvas>
                </div>

                <!-- Mood Distribution Chart -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                        </svg>
                        Distribusi Level Mood
                    </h3>
                    <canvas id="userMoodDistributionChart" width="400" height="200"></canvas>
                </div>
            </div>

            <!-- Weekly Average Chart -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10m0 0l-2-2m2 2l2-2m6-6v2a2 2 0 01-2 2H8a2 2 0 01-2-2v-2m8 0H8"></path>
                    </svg>
                    Rata-rata Mood Mingguan
                </h3>
                <canvas id="userWeeklyMoodChart" width="600" height="200"></canvas>
            </div>

            @if($recentMoods->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Riwayat Mood 7 Hari Terakhir</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Mood</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Level</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($recentMoods as $mood)
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-600">{{ $mood->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-2 text-sm font-medium text-gray-800">{{ $mood->mood }}</td>
                                <td class="px-4 py-2 text-sm">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $mood->mood_level >= 7 ? 'bg-green-100 text-green-800' : ($mood->mood_level >= 4 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $mood->mood_level }}/10
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Chart.js Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // User Mood Trend Chart (30 days)
        const userMoodTrendCtx = document.getElementById('userMoodTrendChart');
        if (userMoodTrendCtx) {
            const moodTrendData = @json($moodTrendData);
            new Chart(userMoodTrendCtx, {
                type: 'line',
                data: {
                    labels: moodTrendData.map(item => {
                        const date = new Date(item.date);
                        return date.toLocaleDateString('id-ID', {
                            month: 'short',
                            day: 'numeric'
                        });
                    }),
                    datasets: [{
                        label: 'Rata-rata Mood',
                        data: moodTrendData.map(item => parseFloat(item.avg_mood).toFixed(1)),
                        borderColor: 'rgb(34, 197, 94)',
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: 'rgb(34, 197, 94)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            min: 1,
                            max: 10,
                            ticks: {
                                stepSize: 1
                            }
                        },
                        x: {
                            ticks: {
                                maxRotation: 45,
                                minRotation: 45
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    }
                }
            });
        }

        // User Mood Distribution Chart
        const userMoodDistributionCtx = document.getElementById('userMoodDistributionChart');
        if (userMoodDistributionCtx) {
            const moodDistributionData = @json($moodDistribution);
            new Chart(userMoodDistributionCtx, {
                type: 'doughnut',
                data: {
                    labels: moodDistributionData.map(item => `Level ${item.mood_level}`),
                    datasets: [{
                        data: moodDistributionData.map(item => item.count),
                        backgroundColor: [
                            '#EF4444', '#F97316', '#F59E0B', '#EAB308', '#84CC16',
                            '#22C55E', '#10B981', '#06B6D4', '#3B82F6', '#6366F1',
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        }
                    },
                    cutout: '60%'
                }
            });
        }

        // User Weekly Mood Chart
        const userWeeklyMoodCtx = document.getElementById('userWeeklyMoodChart');
        if (userWeeklyMoodCtx) {
            const weeklyMoodData = @json($weeklyMoodAvg);
            new Chart(userWeeklyMoodCtx, {
                type: 'bar',
                data: {
                    labels: weeklyMoodData.map(item => item.week),
                    datasets: [{
                        label: 'Rata-rata Mood',
                        data: weeklyMoodData.map(item => item.avg),
                        backgroundColor: 'rgba(168, 85, 247, 0.6)',
                        borderColor: 'rgb(168, 85, 247)',
                        borderWidth: 2,
                        borderRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            min: 1,
                            max: 10,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }
    </script>
</x-app-layout>