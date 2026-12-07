<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Portofolio</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; margin: 20px; }
        h2 { text-align: center; margin-bottom: 6px; }
        .subtittle { text-align: center; margin-bottom: 16px; color: #666; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 7px; text-align: left; vertical-align: top; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Laporan Data Portofolio</h2>
    <div class="subtittle">Tanggal cetak: {{ date('d-m-Y') }}</div>
    <table>
        <thead>
            <tr><th>No</th><th>Judul</th><th>Deskripsi</th><th>Bunga / Tema</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse ($projects as $index => $project)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->description }}</td>
                    <td>{{ $project->teknologi }}</td>
                    <td>{{ $project->status }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
