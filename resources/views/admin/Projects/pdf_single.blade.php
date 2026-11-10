<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Project - {{ $project->title }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 25px;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #555;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .gambar {
            text-align: center;
            padding: 15px;
        }

        .gambar img {
            width: 300px;
            height: auto;
        }
    </style>
</head>

<body>

    <h2>DETAIL PROJECT</h2>

    <p class="subtitle">Laporan Detail Project</p>

    @php
        $namaGambar = basename($project->image ?? '');
        $imagePath = public_path('images/' . $namaGambar);
    @endphp

    <table>
        <tr>
            <th colspan="2" class="gambar">
                @if (!empty($project->image) && file_exists($imagePath))
                    <img src="{{ $imagePath }}" alt="{{ $project->title }}">
                @else
                    Gambar project tidak tersedia
                @endif
            </th>
        </tr>

        <tr>
            <th colspan="2">Informasi Project</th>
        </tr>

        <tr>
            <td width="30%">Judul</td>
            <td>{{ $project->title }}</td>
        </tr>

        <tr>
            <td>Deskripsi</td>
            <td>{{ $project->description }}</td>
        </tr>

        <tr>
            <td>Teknologi</td>
            <td>{{ $project->teknologi }}</td>
        </tr>

        <tr>
            <td>Status</td>
            <td>{{ $project->status }}</td>
        </tr>
    </table>

</body>

</html>
