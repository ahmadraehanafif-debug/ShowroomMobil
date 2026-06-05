<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Booking Tes Drive</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h1 style="color: #2c3e50;">Pemesanan Tes Drive Baru</h1>
        <p>Pesanan tes drive baru telah diterima. Berikut detailnya:</p>

        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px; font-weight: bold;">Nama</td>
                <td style="padding: 8px;">{{ $booking->customer_name }}</td>
            </tr>
            <tr style="background: #f8f8f8;">
                <td style="padding: 8px; font-weight: bold;">Email Pelanggan</td>
                <td style="padding: 8px;">{{ $booking->customer_email }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; font-weight: bold;">Telepon Pelanggan</td>
                <td style="padding: 8px;">{{ $booking->customer_phone }}</td>
            </tr>
            <tr style="background: #f8f8f8;">
                <td style="padding: 8px; font-weight: bold;">Mobil</td>
                <td style="padding: 8px;">{{ $booking->car->brand }} {{ $booking->car->model }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; font-weight: bold;">Tanggal</td>
                <td style="padding: 8px;">{{ $booking->booking_date->format('d F Y') }}</td>
            </tr>
            <tr style="background: #f8f8f8;">
                <td style="padding: 8px; font-weight: bold;">Waktu</td>
                <td style="padding: 8px;">{{ $booking->preferred_time->format('H:i') }}</td>
            </tr>
            @if($booking->message)
                <tr>
                    <td style="padding: 8px; font-weight: bold;">Catatan Pelanggan</td>
                    <td style="padding: 8px;">{{ $booking->message }}</td>
                </tr>
            @endif
        </table>

        <p style="margin-top: 20px;">Silakan cek daftar pesanan untuk melihat detail lengkap.</p>
        <p>Terima kasih,<br>Tim Showroom Mobil</p>
    </div>
</body>
</html>
