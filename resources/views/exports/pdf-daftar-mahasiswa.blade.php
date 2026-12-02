<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Daftar Mahasiswa Kelas</title>
    <style>
        @page {
            margin: 22pt 24pt;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 9pt;
            color: #1e293b;
            line-height: 1.35;
        }
        .kop-surat {
            width: 100%;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .kop-surat table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop-title {
            font-size: 14pt;
            font-weight: bold;
            color: #1e1b4b;
            text-transform: uppercase;
        }
        .kop-subtitle {
            font-size: 8.5pt;
            color: #64748b;
            margin-top: 2px;
        }
        .badge-kelas {
            display: inline-block;
            background-color: #eef2ff;
            color: #4f46e5;
            font-weight: bold;
            font-size: 8pt;
            padding: 4px 10px;
            border-radius: 4px;
            border: 1px solid #c7d2fe;
        }
        .summary-box {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
        }
        .summary-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 7px 10px;
            text-align: center;
        }
        .summary-card .label {
            font-size: 7pt;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
        }
        .summary-card .value {
            font-size: 11pt;
            font-weight: bold;
            color: #1e1b4b;
            margin-top: 2px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        table.data-table th {
            background-color: #1e1b4b;
            color: #ffffff;
            font-size: 7.5pt;
            font-weight: bold;
            text-transform: uppercase;
            padding: 6px 7px;
            text-align: left;
            border: 1px solid #1e1b4b;
        }
        table.data-table td {
            padding: 6px 7px;
            font-size: 8pt;
            border-bottom: 1px solid #e2e8f0;
            border-left: 1px solid #f1f5f9;
            border-right: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .nim-code {
            font-family: 'Courier New', Courier, monospace;
            font-weight: bold;
            color: #4f46e5;
        }
        .score-pill {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 7.5pt;
            background-color: #eef2ff;
            color: #3730a3;
        }
        .score-scan {
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .progress-container {
            width: 100%;
            background-color: #e2e8f0;
            border-radius: 4px;
            height: 5px;
            overflow: hidden;
            margin-top: 2px;
        }
        .progress-bar {
            height: 100%;
            background-color: #4f46e5;
            border-radius: 4px;
        }
        .progress-bar-done {
            background-color: #10b981;
        }
        .footer-table {
            width: 100%;
            margin-top: 22px;
            border-collapse: collapse;
        }
        .footer-note {
            font-size: 7.5pt;
            color: #94a3b8;
            font-style: italic;
        }
        .ttd-box {
            text-align: right;
            font-size: 8.5pt;
        }
        .ttd-space {
            height: 36px;
        }
    </style>
</head>
<body>

    <div class="kop-surat">
        <table>
            <tr>
                <td>
                    <div class="kop-title">Laporan Lengkap Mahasiswa, Nilai Quiz & Penilaian Praktikum</div>
                    <div class="kop-subtitle">
                        Sistem Pembelajaran SIMPRA &bull; Dicetak pada {{ date('d F Y, H:i') }} WIB
                    </div>
                </td>
                <td style="text-align: right; vertical-align: top;">
                    <span class="badge-kelas">{{ $activeClass->name }}</span>
                </td>
            </tr>
        </table>
    </div>

    <table class="summary-box">
        <tr>
            <td class="summary-card" style="width: 24%;">
                <div class="label">Total Mahasiswa</div>
                <div class="value">{{ $mahasiswaList->count() }} Orang</div>
            </td>
            <td style="width: 1.3%;"></td>
            <td class="summary-card" style="width: 24%;">
                <div class="label">Total Item Kelas</div>
                <div class="value">{{ $totalItems }} Item</div>
            </td>
            <td style="width: 1.3%;"></td>
            <td class="summary-card" style="width: 24%;">
                <div class="label">Jumlah Quiz</div>
                <div class="value">{{ $quizzes->count() }} Quiz</div>
            </td>
            <td style="width: 1.3%;"></td>
            <td class="summary-card" style="width: 24%;">
                <div class="label">Dosen Pengampu</div>
                <div class="value">{{ $activeClass->dosen ? $activeClass->dosen->name : 'Dosen Pengampu' }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%; text-align: center;">No</th>
                <th style="width: 11%;">NIM</th>
                <th style="width: 18%;">Nama Mahasiswa</th>
                <th style="width: 17%;">Email</th>
                <th style="width: 9%; text-align: center;">Bergabung</th>
                <th style="width: 13%; text-align: center;">Progress</th>
                @foreach($quizzes as $quiz)
                    <th style="text-align: center;">{{ $quiz->title }}</th>
                @endforeach
                <th style="width: 8%; text-align: center;">Rata Quiz</th>
                <th style="width: 10%; text-align: center;">Nilai Scan Dosen</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mahasiswaList as $index => $mhs)
                @php
                    $isDone = ($mhs->total_items > 0 && $mhs->completed_count >= $mhs->total_items);
                @endphp
                <tr>
                    <td style="text-align: center; color: #64748b;">{{ $index + 1 }}</td>
                    <td class="nim-code">{{ $mhs->nim }}</td>
                    <td><strong>{{ $mhs->name }}</strong></td>
                    <td style="color: #475569;">{{ $mhs->email }}</td>
                    <td style="text-align: center;">{{ $mhs->joined_date_short }}</td>
                    <td>
                        <div style="font-size: 7.5pt; font-weight: bold; text-align: right; color: {{ $isDone ? '#059669' : '#334155' }};">
                            {{ $mhs->completed_count }}/{{ $mhs->total_items }} ({{ round($mhs->percentage) }}%)
                        </div>
                        <div class="progress-container">
                            <div class="progress-bar {{ $isDone ? 'progress-bar-done' : '' }}" style="width: {{ min(100, $mhs->percentage) }}%;"></div>
                        </div>
                    </td>
                    @foreach($quizzes as $quiz)
                        @php $qScore = $mhs->quiz_scores[$quiz->id] ?? null; @endphp
                        <td style="text-align: center;">
                            @if($qScore !== null)
                                <span class="score-pill">{{ number_format($qScore, 1) }}</span>
                            @else
                                <span style="color: #94a3b8;">-</span>
                            @endif
                        </td>
                    @endforeach
                    <td style="text-align: center; font-weight: bold;">
                        {{ $mhs->avg_quiz !== null ? number_format($mhs->avg_quiz, 1) : '-' }}
                    </td>
                    <td style="text-align: center;">
                        @if($mhs->dosen_scan_score !== null)
                            <span class="score-pill score-scan">{{ number_format($mhs->dosen_scan_score, 1) }}</span>
                        @else
                            <span style="color: #94a3b8;">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 8 + $quizzes->count() }}" style="text-align: center; padding: 18px; color: #94a3b8; font-style: italic;">
                        Tidak ada mahasiswa yang terdaftar di kelas ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="footer-table">
        <tr>
            <td class="footer-note" style="vertical-align: bottom;">
                * Dokumen ini dibuat otomatis oleh sistem SIMPRA. Nilai Quiz & Penilaian Scan Dosen diambil berdasarkan skor tertinggi yang tercatat.
            </td>
            <td class="ttd-box" style="width: 38%;">
                <p>Semarang, {{ date('d F Y') }}</p>
                <p>Dosen Pengampu / Admin Kelas,</p>
                <div class="ttd-space"></div>
                <p><strong><u>{{ $activeClass->dosen ? $activeClass->dosen->name : 'Dosen Pengampu' }}</u></strong></p>
                <p style="font-size: 7.5pt; color: #64748b;">NIDN: {{ $activeClass->dosen ? ($activeClass->dosen->nidn ?: '-') : '-' }}</p>
            </td>
        </tr>
    </table>

</body>
</html>