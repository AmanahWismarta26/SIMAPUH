<div>
    <h2 class="text-xl font-bold mb-4">Rekap Nilai</h2>

    <div class="flex items-center gap-4 mb-4">
        <div>
            <label class="text-sm">Kelas</label>
            <select wire:model="kelasId" class="border rounded p-1">
                @foreach ($kelasList as $k)
                    <option value="{{ $k->id }}">{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm">Mapel</label>
            <select wire:model="mapelId" class="border rounded p-1">
                @foreach ($mapelList as $m)
                    <option value="{{ $m->id }}">{{ $m->nama }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm">Periode</label>
            <select wire:model="periodeId" class="border rounded p-1">
                @foreach ($periodeList as $p)
                    <option value="{{ $p->id }}">{{ $p->nama ?? $p->tahun }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <table class="table-auto w-full border">
        <thead>
            <tr>
                <th class="border p-2">Nama Santri</th>
                @foreach ($aspeks as $aspek)
                    <th class="border p-2">{{ $aspek->nama }}</th>
                @endforeach
                <th class="border p-2 bg-gray-100">Rata-rata</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($santriList as $santri)
                <tr>
                    <td class="border p-2">{{ $santri->nama }}</td>

                    @php
                        $total = 0;
                        $count = 0;
                    @endphp

                    @foreach ($aspeks as $aspek)
                        @php
                            $nilaiSantri = $nilai[$santri->id][$aspek->id][0]->nilai ?? null;
                            if ($nilaiSantri !== null) {
                                $total += $nilaiSantri;
                                $count++;
                            }
                        @endphp
                        <td class="border p-2 text-center">
                            {{ $nilaiSantri !== null ? $nilaiSantri : '-' }}
                        </td>
                    @endforeach

                    <td class="border p-2 text-center font-semibold bg-gray-100">
                        {{ $count ? number_format($total / $count, 2) : '-' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
