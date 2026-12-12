<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notifikasi Status Peminjaman - SiLab</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 24px; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; padding: 24px; border: 1px solid #e5e7eb;">
        <h2 style="color: #435ebe; margin-top: 0;">Notifikasi Status Peminjaman Alat SiLab</h2>
        <p>Halo <strong>{{ $peminjaman->user->name }}</strong>,</p>
        <p>Pengajuan peminjaman alat laboratorium Anda dengan kode <strong>{{ $peminjaman->kode_peminjaman }}</strong> telah diproses oleh Admin dengan status:</p>

        @if($peminjaman->status === 'disetujui')
            <div style="background-color: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 6px; font-weight: bold; margin: 16px 0;">
                STATUS: DISETUJUI
            </div>
        @else
            <div style="background-color: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 6px; font-weight: bold; margin: 16px 0;">
                STATUS: DITOLAK
            </div>
        @endif

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 14px;">
            <tr>
                <td style="padding: 6px 0; color: #6b7280; width: 40%;">Tanggal Pinjam</td>
                <td style="padding: 6px 0;"><strong>{{ $peminjaman->tanggal_pinjam?->format('d M Y') }}</strong></td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #6b7280;">Rencana Kembali</td>
                <td style="padding: 6px 0;"><strong>{{ $peminjaman->tanggal_kembali_rencana?->format('d M Y') }}</strong></td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #6b7280;">Keperluan</td>
                <td style="padding: 6px 0;">{{ $peminjaman->keperluan }}</td>
            </tr>
            @if($peminjaman->catatan)
            <tr>
                <td style="padding: 6px 0; color: #6b7280;">Catatan Admin</td>
                <td style="padding: 6px 0;">{{ $peminjaman->catatan }}</td>
            </tr>
            @endif
        </table>

        <h4 style="margin-bottom: 8px; color: #374151;">Daftar Alat:</h4>
        <ul style="padding-left: 20px; margin-top: 0;">
            @foreach($peminjaman->details as $detail)
                <li>{{ $detail->alat->nama_alat ?? 'Alat' }} ({{ $detail->jumlah }} unit)</li>
            @endforeach
        </ul>

        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 24px 0;">
        <p style="font-size: 12px; color: #9ca3af; margin-bottom: 0;">Email ini dikirim otomatis oleh Sistem Informasi Inventaris Lab (SiLab).</p>
    </div>
</body>
</html>
