<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Routing Error Lab</title></head>
<body style="font-family:system-ui;padding:40px;background:#eff6ff;color:#1e3a8a">
    <h1>Latihan route</h1>
    <p>Contoh tautan berikut sengaja memanggil nama route yang tidak terdaftar:</p>
    <a href="{{ route('students.dashboard.missing') }}">Buka dashboard siswa</a>
</body>
</html>
