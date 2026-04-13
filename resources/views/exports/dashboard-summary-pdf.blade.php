<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Summary - {{ $user->name }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 40px;
            color: #1f2937;
            line-height: 1.6;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #6366f1;
            padding-bottom: 30px;
            margin-bottom: 40px;
        }

        .logo-text {
            font-size: 32px;
            font-weight: bold;
            color: #6366f1;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 18px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .user-info {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #6366f1;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }

        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: #6366f1;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 20px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 15px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 8px;
        }

        .mood-entry {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 10px;
        }

        .mood-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .mood-type {
            font-weight: bold;
            color: #1f2937;
        }

        .mood-date {
            font-size: 12px;
            color: #6b7280;
        }

        .mood-level {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 5px;
        }

        .mood-level.high { background: #dcfce7; color: #166534; }
        .mood-level.medium { background: #fef3c7; color: #92400e; }
        .mood-level.low { background: #fee2e2; color: #991b1b; }

        .quiz-result {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .quiz-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
            text-align: center;
        }

        .quiz-score {
            font-size: 36px;
            font-weight: bold;
            text-align: center;
            color: #fbbf24;
            margin: 15px 0;
        }

        .trend-data {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
        }

        .trend-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .trend-item:last-child {
            border-bottom: none;
        }

        .footer {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }

        .generated-info {
            background: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            margin-top: 30px;
            font-size: 11px;
            color: #6b7280;
            border: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo-text">SIPENA</div>
        <div class="subtitle">Dashboard Summary Report</div>
        <h1>Laporan Ringkasan Aktivitas</h1>
    </div>

    <!-- User Information -->
    <div class="user-info">
        <h3>Informasi Pengguna</h3>
        <p><strong>Nama:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
    </div>

    <!-- Statistics -->
    <div class="section">
        <h2 class="section-title">📊 Statistik Utama</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ $currentStreak }}</div>
                <div class="stat-label">Streak Saat Ini</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $longestStreak }}</div>
                <div class="stat-label">Streak Terpanjang</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $recentMoods->count() }}</div>
                <div class="stat-label">Total Entries (7 hari)</div>
            </div>
        </div>
    </div>

    @if($latestQuiz)
    <!-- Latest Quiz Result -->
    <div class="section">
        <h2 class="section-title">🧠 Hasil Kuis Kepribadian Terakhir</h2>
        <div class="quiz-result">
            <div class="quiz-title">{{ $latestQuiz->result_type }}</div>
            <div class="quiz-score">{{ $latestQuiz->score }}/150</div>
            <p style="text-align: center; margin: 15px 0; font-size: 14px;">
                {{ Str::limit($latestQuiz->result_description, 200) }}
            </p>
            <p style="text-align: center; font-size: 12px; opacity: 0.9;">
                Diambil pada: {{ $latestQuiz->created_at->format('d F Y, H:i') }}
            </p>
        </div>
    </div>
    @endif

    @if($latestMood)
    <!-- Latest Mood -->
    <div class="section">
        <h2 class="section-title">😊 Mood Terakhir</h2>
        <div class="mood-entry">
            <div class="mood-header">
                <span class="mood-type">{{ $latestMood->mood }}</span>
                <span class="mood-date">{{ $latestMood->created_at->format('d F Y, H:i') }}</span>
            </div>
            <span class="mood-level {{ $latestMood->mood_level >= 7 ? 'high' : ($latestMood->mood_level >= 4 ? 'medium' : 'low') }}">
                Level: {{ $latestMood->mood_level }}/10
            </span>
            @if($latestMood->notes)
            <p style="margin-top: 8px; font-size: 14px; color: #4b5563;">{{ $latestMood->notes }}</p>
            @endif
        </div>
    </div>
    @endif

    <!-- Recent Mood Entries -->
    @if($recentMoods->count() > 0)
    <div class="section">
        <h2 class="section-title">📅 Riwayat Mood 7 Hari Terakhir</h2>
        @foreach($recentMoods as $mood)
        <div class="mood-entry">
            <div class="mood-header">
                <span class="mood-type">{{ $mood->mood }}</span>
                <span class="mood-date">{{ $mood->created_at->format('d F Y') }}</span>
            </div>
            <span class="mood-level {{ $mood->mood_level >= 7 ? 'high' : ($mood->mood_level >= 4 ? 'medium' : 'low') }}">
                Level: {{ $mood->mood_level }}/10
            </span>
            @if($mood->notes)
            <p style="margin-top: 8px; font-size: 14px; color: #4b5563;">{{ $mood->notes }}</p>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    <!-- Mood Trend Data -->
    @if($moodTrendData->count() > 0)
    <div class="section">
        <h2 class="section-title">📈 Trend Mood (30 Hari Terakhir)</h2>
        <div class="trend-data">
            @foreach($moodTrendData as $trend)
            <div class="trend-item">
                <span>{{ \Carbon\Carbon::createFromFormat('Y-m-d', $trend->date)->format('d M Y') }}</span>
                <span><strong>Rata-rata: {{ number_format($trend->avg_mood, 1) }}</strong> ({{ $trend->count }} entries)</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p><strong>SIPENA - Sistem Penilaian Kepribadian dan Mood</strong></p>
        <p>Laporan ringkasan dashboard ini dihasilkan secara otomatis</p>
    </div>

    <!-- Generated Info -->
    <div class="generated-info">
        <p><strong>Laporan dihasilkan pada:</strong> {{ $generated_at }}</p>
        <p><strong>Untuk:</strong> {{ $user->name }} ({{ $user->email }})</p>
        <p><em>Data bersifat pribadi dan rahasia</em></p>
    </div>
</body>
</html>
