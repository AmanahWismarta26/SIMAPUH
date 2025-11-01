<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 4px; text-align: center; }
    </style>
</head>
<body>
    <h2>Rekap Nilai Santri</h2>
    <p><strong>Kelas:</strong> {{ $kelas->nama }}</p>
    <p><strong>Mapel:</strong> {{ $mapel->nama }}</p>
    <p><strong>Periode:</strong> {{ $periode->nama ?? '-' }}</p>
<a href="{{ route('penguji.rekap.export', [$kelas->id, $mapel->id]) }}"
   target="_blank"
   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
   Export PDF
</a>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                @foreach ($aspeks as $aspek)
                    <th>{{ $aspek->nama }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($santris as $santri)
                <tr>
                    <td style="text-align: left;">{{ $santri->nama }}</td>
                    @foreach ($aspeks as $aspek)
                        @php
                            $nilai = $nilaiSantris[$santri->id]->firstWhere('aspek_penilaian_id', $aspek->id)?->nilai;
                        @endphp
                        <td>{{ $nilai ?? '-' }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
