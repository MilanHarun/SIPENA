<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Kuis Kepribadian - {{ $user->name }}</title>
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

        .user-info h3 {
            margin: 0 0 10px 0;
            color: #1f2937;
            font-size: 16px;
        }

        .user-info p {
            margin: 5px 0;
            color: #4b5563;
        }

        .result-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .result-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 15px;
            text-align: center;
        }

        .result-score {
            font-size: 48px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
            color: #fbbf24;
        }

        .score-label {
            text-align: center;
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 20px;
        }

        .result-description {
            font-size: 16px;
            line-height: 1.8;
            text-align: justify;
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

        .certificate-seal {
            width: 80px;
            height: 80px;
            border: 3px solid #fbbf24;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px auto;
            background: rgba(251, 191, 36, 0.1);
        }

        .certificate-seal svg {
            width: 40px;
            height: 40px;
            color: #fbbf24;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo-text">SIPENA</div>
        <div class="subtitle">Sistem Penilaian Kepribadian dan Mood</div>
        <h1>Laporan Hasil Kuis Kepribadian</h1>
    </div>

    <!-- User Information -->
    <div class="user-info">
        <h3>Informasi Peserta</h3>
        <p><strong>Nama:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Tanggal Pengambilan Kuis:</strong> {{ $date }}</p>
    </div>

    <!-- Result Section -->
    <div class="result-section">
        <!-- Certificate Seal -->
        <div class="certificate-seal">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>

        <div class="result-title">{{ $quiz->result_type }}</div>

        <div class="result-score">{{ $quiz->score }}/150</div>
        <div class="score-label">Skor Kepribadian</div>

        <div class="result-description">
            {{ $quiz->result_description }}
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p><strong>SIPENA - Sistem Penilaian Kepribadian dan Mood</strong></p>
        <p>Laporan ini dihasilkan secara otomatis oleh sistem SIPENA</p>
        <p>Dokumen ini bersifat resmi dan dapat digunakan untuk keperluan pribadi atau profesional</p>
    </div>

    <!-- Generated Info -->
    <div class="generated-info">
        <p><strong>Dokumen ini dihasilkan pada:</strong> {{ $date }}</p>
        <p><strong>Oleh:</strong> Sistem SIPENA</p>
        <p><em>Laporan bersifat rahasia dan hanya untuk pengguna yang bersangkutan</em></p>
    </div>
</body>
</html>
