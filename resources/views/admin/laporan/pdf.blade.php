<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Reservasi</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #245c45;
            margin: 0;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 11px;
        }
        .stats {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }
        .stat-card {
            flex: 1;
            padding: 10px;
            background: #f7f5ed;
            border-radius: 8px;
            text-align: center;
        }
        .stat-card h3 {
            margin: 0;
            color: #245c45;
            font-size: 20px;
        }
        .stat-card p {
            margin: 5px 0 0;
            color: #666;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background: #e8efe7;
            color: #245c45;
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
            font-size: 11px;
            vertical-align: top;
        }
        tr:nth-child(even) {
            background: #fafbf8;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            color: white;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-success { background: #28a745; }
        .badge-warning { background: #ffc107; color: #333; }
        .badge-danger { background: #dc3545; }
        .badge-secondary { background: #6c757d; }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Wisma Kita</h1>
        <p>Laporan Reservasi</p>
        <p>Periode: {{ Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
    </div>

    <div class="info">
        <div><strong>Total Reservasi:</strong> {{ $totalReservasi }}</div>
        <div><strong>Total Omset:</strong> Rp {{ number_format($totalOmset, 0, ',', '.') }}</div>
    </div>

    <div class="stats">
        <div class="stat-card">
            <h3>{{ $totalDikonfirmasi }}</h3>
            <p>Dikonfirmasi</p>
        </div>
        <div class="stat-card">
            <h3>{{ $totalMenunggu }}</h3>
            <p>Menunggu</p>
        </div>
        <div class="stat-card">
            <h3>{{ $totalDibatalkan }}</h3>
            <p>Dibatalkan</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Check-in</th>
                <th>Pelanggan</th>
                <th>Kamar</th>
                <th>Total Bayar</th>
                <th>Status Reservasi</th>
                <th>Status Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($reservasis as $r)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $r->tgl_checkin }}</td>
                    <td>{{ $r->user->nama_lengkap }}</td>
                    <td>{{ $r->kamar->no_kamar }}</td>
                    <td>Rp {{ number_format($r->total_bayar, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge badge-{{ $r->status_reservasi === 'dikonfirmasi' ? 'success' : ($r->status_reservasi === 'menunggu' ? 'warning' : 'danger') }}">
                            {{ ucfirst($r->status_reservasi) }}
                        </span>
                    </td>
                    <td>
                        @if($r->pembayarans->first())
                            <span class="badge badge-{{ $r->pembayarans->first()->status_pembayaran === 'diterima' ? 'success' : ($r->pembayarans->first()->status_pembayaran === 'ditolak' ? 'danger' : 'warning') }}">
                                {{ ucfirst($r->pembayarans->first()->status_pembayaran) }}
                            </span>
                        @else
                            <span class="badge badge-secondary">Belum Bayar</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d M Y H:i') }} - Sistem Reservasi Wisma Kita
    </div>
</body>
</html>