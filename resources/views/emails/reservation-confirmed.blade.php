<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Reservasi - Wisma Kita</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #245c45; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border-radius: 0 0 8px 8px; }
        .detail { margin: 15px 0; }
        .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #ddd; }
        .btn {
            display: inline-block;
            background: #245c45;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 15px;
        }
        .footer { margin-top: 20px; font-size: 12px; color: #666; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Wisma Kita</h1>
            <p>Konfirmasi Reservasi Kamar</p>
        </div>
        <div class="content">
            <p>Halo, <strong>{{ $reservasi->user->nama_lengkap }}</strong>,</p>
            <p>Reservasi kamar kamu telah berhasil dibuat.</p>

            <div class="detail">
                <h3>Detail Reservasi</h3>
                <div class="detail-row"><span>Nomor Reservasi:</span><strong>#{{ $reservasi->id_reservasi }}</strong></div>
                <div class="detail-row"><span>Kamar:</span><strong>{{ $reservasi->kamar->no_kamar }} ({{ $reservasi->kamar->tipe_kamar }})</strong></div>
                <div class="detail-row"><span>Check-in:</span><strong>{{ $reservasi->tgl_checkin }}</strong></div>
                <div class="detail-row"><span>Check-out:</span><strong>{{ $reservasi->tgl_checkout }}</strong></div>
                <div class="detail-row"><span>Total Bayar:</span><strong>Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}</strong></div>
                <div class="detail-row"><span>Status:</span><strong>Menunggu pembayaran</strong></div>
            </div>

            <p>Silakan segera melakukan pembayaran dan unggah bukti transfer melalui halaman dashboard kamu.</p>
            <a href="{{ route('user.dashboard') }}" class="btn">Lihat Detail Reservasi</a>

            <div class="footer">
                Terima kasih telah memilih Wisma Kita.<br>
                Tim Wisma Kita
            </div>
        </div>
    </div>
</body>
</html>