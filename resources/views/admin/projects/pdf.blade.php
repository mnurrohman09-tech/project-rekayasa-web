<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Data Project</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h2 { text-align: center; margin-bottom: 5px; }
        .subtitle { text-align: center; margin-bottom: 20px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; vertical-align: middle; }
        th { background-color: #f2f2f2; text-align: center; }
        .project-img {
            width: 50px;
            height: auto;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <h2>LAPORAN DATA PROJECT</h2>
    <div class="subtitle">Tanggal Cetak: {{ date('d-m-Y') }}</div>
    
    <table border="1" cellspacing="0" cellpadding="5">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Gambar</th>
                <th width="20%">Judul</th>
                <th width="33%">Deskripsi</th>
                <th width="15%">Teknologi</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($projects as $index => $project)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center;">
                    @if ($project->image && file_exists(public_path('images/' . $project->image)))
                        <!-- Perbaikan utama agar gambar tampil di DomPDF -->
                        <img src="{{ public_path('images/' . $project->image) }}" class="project-img">
                    @else
                        <span style="color: #999; font-size: 9px;">Tidak ada gambar</span>
                    @endif
                </td>
                <td>{{ $project->title }}</td>
                <td>{{ $project->description }}</td>
                <td>{{ $project->teknologi }}</td>
                <td>{{ $project->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>