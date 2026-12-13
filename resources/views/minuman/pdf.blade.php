<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Minuman</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #dddddd;
        }

        img {
            width: 65px;
            height: 65px;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA MENU MINUMAN</h2>

    <table>
        <thead>
            <tr>
                <th>ID Minuman</th>
                <th>Gambar</th>
                <th>Nama Minuman</th>
                <th>Jenis</th>
                <th>Harga</th>
                <th>Ukuran</th>
            </tr>
        </thead>

        <tbody>
            @forelse($minumans as $minuman)
                <tr>
                    <td>{{ $minuman->id }}</td>

                    <td>
                        @php
                        $pathGambar = public_path($minuman->gambar);
                        @endphp

                        @if(file_exists($pathGambar))
                        <img src="{{ $pathGambar }}">
                        @else
                        Gambar tidak tersedia
                        @endif
                    </td>

                    <td>{{ $minuman->nama_minuman }}</td>
                    <td>{{ $minuman->jenis }}</td>
                    <td>Rp {{ number_format($minuman->harga, 0, ',', '.') }}</td>
                    <td>{{ $minuman->ukuran }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data minuman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
