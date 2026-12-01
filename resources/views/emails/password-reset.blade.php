<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reset Password - Wisma Kita</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #245c45; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border-radius: 0 0 8px 8px; }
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
            <p>Reset Password</p>
        </div>
        <div class="content">
            <p>Halo,</p>
            <p>Kami menerima permintaan reset password untuk akun {{ $accountType }} dengan email <strong>{{ $email }}</strong>.</p>
            <p>Klik tombol di bawah untuk membuat password baru:</p>
            
            <a href="{{ route('password.reset', $token) }}" class="btn">Reset Password</a>
            
            <p class="footer">Link ini akan kedaluwarsa dalam 60 menit. Jika Anda tidak meminta reset password, abaikan email ini.<br>
            Tim Wisma Kita</p>
        </div>
    </div>
</body>
</html>