<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h2>Data dari Session</h2>
    <p>Nama: <strong>{{ $nama }}</strong></p>
    <p>NIM: <strong>{{ $nim }}</strong></p>
    <a href="{{ route('mahasiswa.form') }}">Kembali ke form</a>
</body>
</html>