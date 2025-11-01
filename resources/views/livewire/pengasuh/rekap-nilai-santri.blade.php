<div class="main-content ml-60 p-6">
  <div class="max-w-6xl mx-auto space-y-6 bg-white rounded shadow p-6">
    <h2 class="text-2xl font-semibold">Rekap Nilai Santri</h2>

    {{-- Filter Kelas & Mapel --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label class="block mb-1 font-medium text-gray-700">Kelas</label>
            <select wire:model="kelasId" class="w-full p-2 border rounded">
                <option value="">-- Pilih Kelas --</option>
                @foreach($kelasList as $k)
                    <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1 font-medium text-gray-700">Mapel</label>
            <select wire:model="mapelId" class="w-full p-2 border rounded">
                <option value="">-- Pilih Mapel --</option>
                @foreach($mapelList as $m)
                    <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-end">
            <button wire:click="lihatRekap" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded shadow">
                Lihat Rekap
            </button>
        </div>
    </div>

    {{-- Tabel Rekap --}}
    @if(!empty($rekapList))
    <div class="overflow-x-auto mt-6">
        <table class="min-w-full border border-gray-300 rounded-md overflow-hidden">
            <thead class="bg-gray-100 text-gray-700 text-sm font-semibold">
                <tr>
                    <th class="border-b px-4 py-2 text-left">No</th>
                    <th class="border-b px-4 py-2 text-left">Nama Santri</th>
                    @foreach ($aspeks as $aspek)
                        <th class="border-b px-4 py-2 text-center">{{ $aspek->nama_aspek }}</th>
                    @endforeach
                    <th class="border-b px-4 py-2 text-center">Rata-rata</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @foreach ($rekapList as $index => $rekap)
                    @php
                        $isTop10 = $index < 10; // 10 santri terbaik
                        $rowClass = $isTop10 ? 'bg-orange-400 text-gray-900 font-semibold' : 'hover:bg-gray-50';
                    @endphp
                    <tr class="border-b {{ $rowClass }}">
                        <td class="px-4 py-2">{{ $index + 1 }} {{ $isTop10 ? '⭐' : '' }}</td>
                        <td class="px-4 py-2">{{ $rekap['nama'] }}</td>

                        @foreach ($aspeks as $aspek)
                            @php $nilai = $rekap['nilai'][$aspek->id] ?? null; @endphp
                            <td class="px-4 py-2 text-center">
                                @if(is_null($nilai))
                                    <span class="text-red-600 font-bold">❌</span>
                                @else
                                    {{ number_format($nilai, 2) }}
                                @endif
                            </td>
                        @endforeach

                        <td class="px-4 py-2 text-center font-semibold">
                            {{ $rekap['rata_rata'] !== null ? number_format($rekap['rata_rata'], 2) : '❌' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
        <p class="mt-6 text-gray-500 text-center">Belum ada data santri.</p>
    @endif
</div>
</div>
