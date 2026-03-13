@props(['no' => 1])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h1>Data Mahasiswa</h1>
    <hr>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jenis Kelamin</th>
            <th>Usia</th>
            <th>Prodi</th>
        </tr>
        @foreach ($mahasiswa as $m)
        <tr>
            <td>{{ $no++ }}</td>
            <!-- Errornya justru di sini -->
            <td>{{ $m->nama ?? "-" }}</td>
            <td>{{ $m->nim ?? "-" }}</td>
            <td>{{ $m->jenis_kelamin ?? "-" }}</td>
            <td>{{ $m->usia ?? "-" }}</td>
            <td>{{ $m->prodi['nama'] ?? "-" }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>