<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #2c3e50;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
            color: #666;
        }
        .summary {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            border: 1px solid #ddd;
        }
        .summary-item {
            display: table-cell;
            padding: 15px;
            border-right: 1px solid #ddd;
            text-align: center;
        }
        .summary-item:last-child {
            border-right: none;
        }
        .summary-item .label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }
        .summary-item .value {
            font-size: 24px;
            font-weight: bold;
            color: #4f46e5;
        }
        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .section h2 {
            font-size: 16px;
            margin: 0 0 10px 0;
            padding-bottom: 5px;
            border-bottom: 1px solid #4f46e5;
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #f5f5f5;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            font-size: 12px;
            border-bottom: 1px solid #ddd;
        }
        td {
            padding: 8px 10px;
            border-bottom: 1px solid #eee;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #999;
        }
        .stats-table {
            width: 100%;
            display: table;
            margin-bottom: 15px;
        }
        .stat-col {
            display: table-cell;
            width: 50%;
            padding-right: 10px;
        }
        .stat-col:nth-child(2) {
            padding-right: 0;
            padding-left: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>Universitas Sulawesi Barat - Fakultas MIPA</p>
        <p>Laporan Rekap Prestasi</p>
        <p>Tanggal: {{ $date }}</p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <div class="label">Total Prestasi</div>
            <div class="value">{{ $total }}</div>
        </div>
        <div class="summary-item">
            <div class="label">Kategori</div>
            <div class="value">{{ $kategoriCount->count() }}</div>
        </div>
        <div class="summary-item">
            <div class="label">Tingkat</div>
            <div class="value">{{ $tingkatCount->count() }}</div>
        </div>
        <div class="summary-item">
            <div class="label">Tahun</div>
            <div class="value">{{ $tahunCount->count() }}</div>
        </div>
    </div>

    <div class="section">
        <h2>Rekap per Kategori</h2>
        <table>
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th style="text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoriCount as $kategori => $count)
                    <tr>
                        <td>{{ $kategori ?? 'N/A' }}</td>
                        <td style="text-align: right;">{{ $count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" style="text-align: center; color: #999;">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Rekap per Tingkat</h2>
        <table>
            <thead>
                <tr>
                    <th>Tingkat</th>
                    <th style="text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tingkatCount as $tingkat => $count)
                    <tr>
                        <td>{{ $tingkat ?? 'N/A' }}</td>
                        <td style="text-align: right;">{{ $count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" style="text-align: center; color: #999;">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Rekap per Tahun</h2>
        <table>
            <thead>
                <tr>
                    <th>Tahun</th>
                    <th style="text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tahunCount as $tahun => $count)
                    <tr>
                        <td>{{ $tahun ?? 'N/A' }}</td>
                        <td style="text-align: right;">{{ $count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" style="text-align: center; color: #999;">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh Sistem Data Prestasi FMIPA</p>
        <p>&copy; {{ date('Y') }} Universitas Sulawesi Barat. All rights reserved.</p>
    </div>
</body>
</html>
