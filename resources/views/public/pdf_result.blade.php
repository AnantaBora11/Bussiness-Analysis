<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hasil Analisis - PRAL</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.6;
            font-size: 14px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #5a6d59; /* Primary color approx */
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .brand {
            font-size: 28px;
            font-weight: bold;
            color: #5a6d59;
            text-transform: uppercase;
        }
        .meta {
            color: #888;
            font-size: 12px;
            margin-top: 5px;
        }
        h2, h3, h4 {
            color: #2c3e2e;
        }
        .section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .main-score {
            text-align: center;
            background-color: #f4f7f4;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .score-circle {
            font-size: 48px;
            font-weight: bold;
            color: #5a6d59;
            margin-bottom: 10px;
        }
        .main-title {
            font-size: 24px;
            margin: 10px 0;
            color: #2c3e2e;
        }
        .table-alt {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .table-alt th, .table-alt td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .table-alt th {
            background-color: #f9f9f9;
            font-size: 12px;
            text-transform: uppercase;
            color: #666;
        }
        .score-bar {
            background-color: #eee;
            height: 8px;
            border-radius: 4px;
            width: 100px;
            display: inline-block;
            vertical-align: middle;
            margin-right: 10px;
        }
        .score-fill {
            background-color: #d4a373; /* Secondary color approx */
            height: 100%;
            border-radius: 4px;
        }
        .inputs-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .inputs-table td {
            padding: 8px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }
        .label-val {
            font-weight: bold;
            white-space: nowrap;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #aaa;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">PRAL</div>
        <div>Expert System Business Analysis</div>
        <div class="meta">Tanggal Analisis: {{ $date }}</div>
    </div>

    <!-- Main Recommendation -->
    <div class="section main-score">
        <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 2px; color: #888; margin-bottom: 10px;">Rekomendasi Utama</div>
        <div class="score-circle">{{ $main_result['score'] }}%</div>
        <div class="main-title">{{ $main_result['title'] }}</div>
    </div>

    <!-- Alternatives -->
    <div class="section">
        <h3>Peluang Strategi Lainnya</h3>
        <table class="table-alt">
            <thead>
                <tr>
                    <th width="60%">Strategi</th>
                    <th width="40%">Potensi Keberhasilan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($alternatives as $alt)
                <tr>
                    <td><strong>{{ $alt['title'] }}</strong></td>
                    <td>
                        <div class="score-bar">
                            <div class="score-fill" style="width: {{ $alt['score'] }}%;"></div>
                        </div>
                        <span style="font-weight:bold; color: #d4a373;">{{ $alt['score'] }}%</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Details -->
    <div class="section">
        <h3>Rincian Rekomendasi Teratas</h3>
        @foreach($all_results as $index => $res)
            @if($index < 3)
            <div style="margin-bottom: 15px; padding: 15px; border: 1px solid #eee; border-radius: 8px;">
                <div style="margin-bottom: 5px;">
                    <span style="background-color: #5a6d59; color: #fff; border-radius: 50%; width: 20px; height: 20px; display: inline-block; text-align: center; line-height: 20px; font-size: 12px; margin-right: 10px;">{{ $index + 1 }}</span>
                    <strong style="font-size: 16px;">{{ $res['title'] }}</strong>
                    <span style="float: right; font-weight: bold; color: #5a6d59;">{{ $res['score'] }}%</span>
                </div>
                <div style="color: #666; font-size: 13px; margin-left: 35px;">
                    {{ $res['description'] ?? 'Tidak ada deskripsi tersedia.' }}

                    @if(!empty($res['recommendation']))
                    <div style="margin-top: 15px; padding: 10px; background-color: #f9f9f9; border-radius: 5px;">
                        <strong style="color: #5a6d59; font-size: 11px; text-transform: uppercase;">Rekomendasi Aksi:</strong>
                        <ul style="margin: 5px 0 0 20px; padding: 0; color: #444;">
                            @foreach(explode("\n", $res['recommendation']) as $line)
                                @if(trim($line))
                                <li style="margin-bottom: 5px;">
                                    {{ str_replace(['•', '-'], '', trim($line)) }}
                                </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        @endforeach
    </div>

    <!-- Inputs -->
    <div class="section">
        <h3>Ringkasan Masukan Anda</h3>
        <table class="inputs-table">
            @foreach($inputs as $key => $val)
            <tr>
                <td width="70%">{{ $key }}</td>
                <td width="30%" class="label-val">{{ $val }}</td>
            </tr>
            @endforeach
        </table>
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} PRAL Expert System. Dokumen ini dibuat secara otomatis.
    </div>
</body>
</html>
