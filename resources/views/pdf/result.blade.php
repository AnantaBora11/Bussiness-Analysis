<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Hasil Diagnosis Bisnis - PRAL</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #44624a;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 32px;
            font-weight: bold;
            color: #44624a;
            margin-bottom: 5px;
        }
        .subtitle {
            font-size: 14px;
            color: #666;
        }
        .section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #44624a;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .score-box {
            background-color: #f8f9fa;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        .score-val {
            font-size: 48px;
            font-weight: bold;
            color: #44624a;
            display: block;
        }
        .diagnosis-tag {
            display: inline-block;
            background-color: #d1fae5;
            color: #065f46;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 10px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #eee;
            padding: 10px;
            font-size: 12px;
        }
        .table th {
            background-color: #f8f9fa;
            text-align: left;
        }
        .recommendation-box {
            border: 1px solid #c0cfb2;
            background-color: #fcfdfa;
            padding: 20px;
            border-radius: 8px;
        }
        .rec-title {
            color: #44624a;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">PRAL</div>
        <div class="subtitle">Sistem Pakar Analisis Bisnis berbasis Certainty Factor</div>
        <div class="subtitle">Tanggal Laporan: {{ $date }}</div>
    </div>

    <div class="section">
        <div class="score-box">
            <div style="font-size: 14px; color: #888; text-transform: uppercase; letter-spacing: 2px;">Peluang Sukses</div>
            <span class="score-val">{{ $score }}%</span>
            <div class="diagnosis-tag">{{ $diagnosis }}</div>
            <p style="font-size: 12px; color: #666; margin-top: 10px;">Nilai Certainty Factor: {{ $cf_score }}</p>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Rekomendasi Utama</div>
        <div class="recommendation-box">
            <div class="rec-title">{{ $recommendation }}</div>
            <div style="font-size: 13px; color: #666; margin-bottom: 15px; font-style: italic;">{{ $recommendation_desc }}</div>
            <p style="font-size: 12px;">{{ $recommendation_detail }}</p>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Peluang Strategis Lainnya</div>
        <table class="table">
            <thead>
                <tr>
                    <th>Strategi</th>
                    <th>Fokus</th>
                    <th style="text-align: right;">Potensi Skor</th>
                </tr>
            </thead>
            <tbody>
                @foreach($alternatives as $alt)
                <tr>
                    <td><strong>{{ $alt['name'] }}</strong></td>
                    <td>{{ $alt['detail'] }}</td>
                    <td style="text-align: right; font-weight: bold;">{{ $alt['score'] }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Detail Analisis</div>
        @foreach($insights as $insight)
            <div style="margin-bottom: 15px;">
                <strong style="color: {{ $insight['type'] == 'strength' ? '#44624a' : '#c2410c' }}; font-size: 14px;">
                    {{ $insight['title'] }}
                </strong>
                <p style="font-size: 12px; margin-top: 5px;">{{ $insight['desc'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="section">
        <div class="section-title">Ringkasan Input Data</div>
        <table class="table">
            <thead>
                <tr>
                    <th>Indikator</th>
                    <th>Jawaban User</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inputs as $key => $val)
                <tr>
                    <td>{{ $key }}</td>
                    <td><b>{{ $val }}</b></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Laporan ini digenerate secara otomatis oleh sistem PRAL.</p>
        <p>&copy; {{ date('Y') }} PRAL Expert System. All rights reserved.</p>
    </div>
</body>
</html>
