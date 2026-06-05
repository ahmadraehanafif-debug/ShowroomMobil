<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>Verifikasi Email - Showroom Mobil</title>
	<style>
		body { font-family: Arial, Helvetica, sans-serif; color: #333; }
		.panel { background: #f8f9fa; padding: 16px; border-radius: 6px; display: inline-block; font-weight: bold; font-size: 1.5rem; }
		.footer { color: #777; margin-top: 20px; font-size: 0.9rem; }
	</style>
</head>
<body>
	<h2>Verifikasi Email Anda</h2>

	<p>Halo {{ $userName }},</p>

	@if ($purpose === 'reset_password')
		<p>Anda telah meminta untuk mereset password akun Anda.</p>
	@else
		<p>Terima kasih telah mendaftar di Showroom Mobil!</p>
	@endif

	<p>Gunakan kode OTP di bawah ini untuk melanjutkan proses:</p>

	<div class="panel">{{ $otpCode }}</div>

	<p>Kode ini berlaku selama <strong>10 menit</strong>. Jangan bagikan kode ini kepada siapapun.</p>

	@if ($purpose === 'reset_password')
		<p>Jika Anda tidak meminta reset password, abaikan email ini.</p>
	@else
		<p>Kode ini hanya berlaku untuk verifikasi akun baru Anda.</p>
	@endif

	<div class="footer">
		Regards,<br>
		<strong>Showroom Mobil</strong><br>
		Jika Anda mengalami kesulitan, hubungi support kami di info@showroommobil.id
	</div>
</body>
</html>
