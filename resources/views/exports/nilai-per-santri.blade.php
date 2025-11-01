<!DOCTYPE html>
<html>
<head>
    <title>Nilai Santri</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
    </style>
</head>
<body>
    <h2>Rekap Nilai Santri</h2>
    <p><strong>Nama:</strong> {{ $santri->nama }}</p>
    <p><strong>Kelas:</strong> {{ $santri->kelas->nama }}</p>
    <p><strong>Mapel:</strong> {{ $mapel->nama }}</p>
    <p><strong>Periode:</strong> {{ $periode->nama }}</p>

    <table>
        <thead>
            <tr>
                <th>Aspek Penilaian</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($aspeks as $aspek)
                <tr>
                    <td>{{ $aspek->nama }}</td>
                    <td>{{ $nilai[$aspek->id]->nilai ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
