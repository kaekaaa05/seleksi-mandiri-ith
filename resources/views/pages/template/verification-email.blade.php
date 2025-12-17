<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
</head>
<body>
    <h1>Verifikasi Email</h1>
    <p>Terima kasih telah melakukan registrasi melalui website resmi admission ITH. Silahkan melakukan verifikasi akun gmail Anda dengan menekan link dibawah ini</p>
    <a href="{{ url('verify-email/' . $uuid) }}">Verifikasi Email</a>
</body>
</html>
