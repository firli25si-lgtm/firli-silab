<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Berhasil - SiLab</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 24px; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; padding: 24px; border: 1px solid #e5e7eb;">
        <h2 style="color: #435ebe; margin-top: 0;">Selamat Datang di SiLab, {{ $user->name }}!</h2>
        <p>Akun Anda telah berhasil didaftarkan sebagai <strong>{{ $user->role_name }}</strong> dengan email <strong>{{ $user->email }}</strong>.</p>
        <p>Untuk keamanan akun atau apabila Anda ingin mengatur ulang kata sandi di kemudian hari, Anda dapat menggunakan tautan Reset Password di bawah ini:</p>

        <div style="text-align: center; margin: 28px 0;">
            <a href="{{ $resetUrl }}" style="background-color: #435ebe; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;">
                Reset Password Akun
            </a>
        </div>

        <p style="font-size: 13px; color: #6b7280;">Jika tombol di atas tidak berfungsi, salin dan tempel URL berikut di browser Anda:</p>
        <p style="font-size: 12px; color: #435ebe; word-break: break-all;">{{ $resetUrl }}</p>

        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 24px 0;">
        <p style="font-size: 12px; color: #9ca3af; margin-bottom: 0;">Email ini dikirim otomatis oleh Sistem Informasi Inventaris Lab (SiLab).</p>
    </div>
</body>
</html>
