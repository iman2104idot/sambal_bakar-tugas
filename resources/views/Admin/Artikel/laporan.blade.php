<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Artikel</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2, p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #512b1b;
            color: white;
        }

        img {
    width: 65px;
    height: 55px;
    object-fit: cover;
}
    </style>
</head>
<body>

    <h2>LAPORAN DATA ARTIKEL</h2>
    <p>Sambal Bakar Indonesia</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Judul Artikel</th>
                <th>Penulis</th>
                <th>Tanggal Publikasi</th>
            </tr>
        </thead>

       <tbody>
    @forelse ($artikels as $artikel)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>
                @if($artikel->gambar && file_exists(public_path('storage/' . $artikel->gambar)))
                    <img src="{{ public_path('storage/' . $artikel->gambar) }}"
                         width="65"
                         height="55">
                @else
                    -
                @endif
            </td>

            <td>{{ $artikel->judul }}</td>
            <td>{{ $artikel->penulis }}</td>

            <td>
                {{ $artikel->tanggal_publikasi
                    ? $artikel->tanggal_publikasi->format('d-m-Y')
                    : '-' }}
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" style="text-align: center;">
                Belum ada data artikel.
            </td>
        </tr>
    @endforelse
</tbody>
    </table>

</body>
</html>