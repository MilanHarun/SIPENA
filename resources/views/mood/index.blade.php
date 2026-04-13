<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Mood - SIPENA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-50 to-teal-50 min-h-screen">
    <div class="container mx-auto px-4 py-6 max-w-3xl">
        <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl sm:text-3xl font-bold text-green-700">Catat Mood Harian</h1>
                <div class="flex gap-3">
                    <div x-data="{ showExportModal: false }" class="relative">
                        <button @click="showExportModal = true" class="text-green-600 hover:text-green-700 text-sm font-medium flex items-center gap-1 bg-green-50 hover:bg-green-100 px-3 py-2 rounded-lg transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Export CSV
                        </button>

                        <!-- Export Modal -->
                        <div x-show="showExportModal" x-cloak @click.away="showExportModal = false"
                             class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showExportModal = false"></div>

                                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                        <div class="sm:flex sm:items-start">
                                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                                                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            </div>
                                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                    Export Data Mood
                                                </h3>
                                                <div class="mt-4">
                                                    <p class="text-sm text-gray-500 mb-4">
                                                        Pilih rentang tanggal untuk export data mood Anda ke format CSV.
                                                    </p>

                                                    <form action="{{ route('export.mood.csv') }}" method="GET" class="space-y-4">
                                                        <div class="grid grid-cols-2 gap-4">
                                                            <div>
                                                                <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                                                                <input type="date" id="start_date" name="start_date"
                                                                       value="{{ now()->subDays(30)->format('Y-m-d') }}"
                                                                       class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500">
                                                            </div>
                                                            <div>
                                                                <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
                                                                <input type="date" id="end_date" name="end_date"
                                                                       value="{{ now()->format('Y-m-d') }}"
                                                                       class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500">
                                                            </div>
                                                        </div>

                                                        <div class="flex justify-end space-x-3 pt-4">
                                                            <button type="button" @click="showExportModal = false"
                                                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                                                                Batal
                                                            </button>
                                                            <button type="submit"
                                                                    class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                                                Export CSV
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700 text-sm font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Dashboard
                    </a>
                </div>
            </div>
            <p class="text-center text-gray-500 mb-6">Bagaimana perasaan Anda hari ini?</p>

            <form action="{{ route('mood.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-3">Pilih Mood Anda</label>
                    @error('mood')
                        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                    @enderror
                    <div class="grid grid-cols-3 gap-3">
                        @foreach(['Senang', 'Netral', 'Sedih', 'Bersemangat', 'Lelah', 'Cemas'] as $mood)
                        <label class="flex flex-col items-center p-3 rounded-lg border-2 border-gray-200 cursor-pointer hover:border-green-400 hover:bg-green-50 transition">
                            <input type="radio" name="mood" value="{{ $mood }}" class="w-4 h-4 text-green-600" required>
                            <span class="mt-2 text-sm text-gray-700 font-medium">{{ $mood }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-3">Tingkat Mood (1-10)</label>
                    <input type="range" name="mood_level" min="1" max="10" value="5" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-green-600" id="moodRange" oninput="document.getElementById('moodValue').textContent = this.value">
                    <div class="flex justify-between text-sm text-gray-500 mt-1">
                        <span>1</span>
                        <span class="font-bold text-green-600 text-lg" id="moodValue">5</span>
                        <span>10</span>
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-3">Catatan (Opsional)</label>
                    <textarea name="notes" rows="3" class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Tulis perasaan atau aktivitas hari ini..."></textarea>
                </div>

                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl transition duration-200 text-lg">
                    Simpan Mood
                </button>
            </form>

            @if($moods->count() > 0)
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Riwayat Mood</h2>
                <div class="space-y-3 max-h-64 overflow-y-auto">
                    @foreach($moods as $mood)
                    <div class="flex items-center justify-between bg-gray-50 rounded-lg p-4">
                        <div>
                            <span class="font-semibold text-gray-800">{{ $mood->mood }}</span>
                            <span class="text-gray-500 text-sm ml-2">Level: {{ $mood->mood_level }}/10</span>
                        </div>
                        <span class="text-gray-400 text-sm">{{ $mood->created_at->format('d M Y') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Alpine.js -->
    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>