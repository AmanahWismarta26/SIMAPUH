<div class="p-4 space-y-4">
    <h2 class="text-xl font-bold">Detail Nilai Santri</h2>

    <a href="{{ route('penguji.nilai.detail.pdf', [$santriId, $mapelId]) }}" 
   class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700" 
   target="_blank">
   Cetak PDF
</a>


    <div class="bg-gray-100 p-3 rounded shadow">
        <p><strong>Nama:</strong> {{ $santri->nama }}</p>
        <p><strong>Mapel:</strong> {{ $mapel->nama }}</p>
        <p><strong>Periode:</strong> {{ $periode->nama ?? '-' }}</p>
    </div>

    <table class="table-auto w-full border mt-4">
        <thead>
            <tr>
                <th class="border p-2">Aspek Penilaian</th>
                <th class="border p-2 text-center">Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($aspeks as $aspek)
                <tr>
                    <td class="border p-2">{{ $aspek->nama }}</td>
                    <td class="border p-2 text-center">
                        {{ $nilai[$aspek->id]->nilai ?? '-' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
