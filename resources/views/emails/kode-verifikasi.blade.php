<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Kode verifikasi</title></head>
<body style="margin:0;padding:24px;background:#f5f4fb;font-family:Arial,Helvetica,sans-serif;color:#1d1b3a">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:480px;margin:0 auto;background:#ffffff;border-radius:12px;border:1px solid #e4e1f2">
    <tr><td style="padding:24px 28px 8px;font-weight:700;font-size:16px;color:#4b2fbf">{{ config('app.name') }}</td></tr>
    <tr><td style="padding:8px 28px">
      <p style="margin:0 0 12px;font-size:15px">Halo {{ $user->name }},</p>
      <p style="margin:0 0 16px;font-size:15px;line-height:1.5">Gunakan kode berikut untuk memverifikasi email Anda:</p>
      <p style="margin:0 0 16px;font-size:32px;letter-spacing:8px;font-weight:700;text-align:center;background:#f5f4fb;border-radius:8px;padding:14px 0">{{ $kode }}</p>
      <p style="margin:0 0 8px;font-size:13px;color:#6b6880;line-height:1.5">Kode berlaku {{ $menit }} menit dan hanya bisa salah dimasukkan 3 kali.</p>
      <p style="margin:0 0 20px;font-size:13px;color:#6b6880;line-height:1.5">Jangan bagikan kode ini kepada siapa pun. Bila Anda tidak merasa mendaftar, abaikan email ini.</p>
    </td></tr>
  </table>
</body>
</html>
