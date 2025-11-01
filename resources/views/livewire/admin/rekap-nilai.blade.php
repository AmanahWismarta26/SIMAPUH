<main class="main-content flex-1 p-3 md:p-4 lg:p-5 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto bg-gray-50">
        {{-- ================= HEADER ================= --}}
        <div class="mb-3 md:mb-4">
            <h1 class="text-xl md:text-2xl font-bold text-gray-800 flex items-center">
                <svg class="w-5 h-5 md:w-6 md:h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Rekap Nilai Santri
            </h1>
        </div>

        {{-- ================= FILTER ================= --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 md:p-4 mb-3 md:mb-4">
            <div class="border-b border-gray-200 pb-3 mb-4">
                <h2 class="text-base md:text-lg font-medium text-gray-800">Filter Data</h2>
                <p class="text-xs md:text-sm text-gray-600 mt-1">Pilih periode, kelas, dan mata pelajaran</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Periode</label>
                    <select wire:model.live="periodeId" class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500">
                        @foreach($periodeList as $periode)
                            <option value="{{ $periode->id }}">{{ $periode->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kelas</label>
                    <select wire:model.live="kelasId" class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500">
                        @foreach($kelasList as $kelas)
                            <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Mata Pelajaran</label>
                    <select wire:model.live="mapelId" class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500">
                        @foreach($mapelList as $mapel)
                            <option value="{{ $mapel->id }}">{{ $mapel->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- ================= ACTION BUTTONS ================= --}}
            <div class="flex flex-wrap gap-2 pt-4 mt-4 border-t border-gray-200">
                <button wire:click="refresh" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm">
                    Refresh
                </button>
                <button wire:click="export" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm">
                    Export Excel
                </button>

                @if ($kelasId && $mapelId && $periodeId)
                    <a href="{{ route('admin.spk', ['periode' => $periodeId, 'kelas' => $kelasId, 'mapel' => $mapelId]) }}"
                       class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm">
                        Proses SPK SAW
                    </a>
                @endif

                @if(count($hasilSpkList) > 0)
                    <button wire:click="resetSpk"
                            onclick="return confirm('Yakin ingin reset hasil SPK?')"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm">
                        Reset SPK
                    </button>
                @endif
            </div>
        </div>

        {{-- ================= ALERT ================= --}}
        @if (session()->has('message'))
            <div class="mb-4 bg-green-50 border-l-4 border-green-500 p-4 rounded-md">
                <p class="text-sm text-green-700">{{ session('message') }}</p>
            </div>
        @endif
        @if (session()->has('error'))
            <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded-md">
                <p class="text-sm text-red-700">{{ session('error') }}</p>
            </div>
        @endif

        {{-- ================= LOADING ================= --}}
        <div wire:loading wire:target="kelasId,mapelId,periodeId,refresh" class="mb-4 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-md">
            <span class="text-sm text-blue-700">Loading data...</span>
        </div>

        {{-- ================= TABEL REKAP ================= --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden" wire:loading.remove>
            <div class="px-4 py-3 border-b border-gray-200 bg-blue-50 flex justify-between items-center">
                <h2 class="text-base md:text-lg font-medium text-blue-800">Rekap Nilai Berdasarkan Aspek</h2>
                @if(count($rekapList) > 0)
                    <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">
                        {{ count($rekapList) }} santri
                    </span>
                @endif
            </div>

            <div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-100 text-xs font-medium text-gray-500 uppercase">
                <th class="px-4 py-2">No</th>
                <th class="px-4 py-2">Nama Santri</th>
                @foreach ($aspeks as $aspek)
                    <th class="px-4 py-2 text-center">{{ $aspek->nama_aspek }}</th>
                @endforeach
                <th class="px-4 py-2 text-center">Skor SPK</th>
                <th class="px-4 py-2 text-center">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse ($rekapList as $index => $rekap)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-center">{{ $index + 1 }}</td>
                    <td class="px-4 py-3">{{ $rekap['nama'] }}</td>

                    {{-- Nilai tiap aspek --}}
                    @foreach ($aspeks as $aspek)
                        @php $nilai = $rekap['nilai'][$aspek->id] ?? null; @endphp
                        <td class="px-4 py-3 text-center">
                            @if (is_null($nilai))
                                <span class="text-gray-400">-</span>
                            @else
                                {{ (int)$nilai }}
                            @endif
                        </td>
                    @endforeach

                    {{-- Skor SPK --}}
                    <td class="px-4 py-3 text-center">
                        @if ($rekap['skor_spk'])
                            {{ number_format($rekap['skor_spk'], 3) }}
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>

                    {{-- Status --}}
                    <td class="px-4 py-3 text-center">
                        @php
                            $statusClass = match(true) {
                                str_contains($rekap['status'], 'Kandidat Terbaik') => 'bg-purple-100 text-purple-700',
                                $rekap['status'] === 'Tidak memilih mapel ini' => 'bg-gray-100 text-gray-800',
                                $rekap['status'] === 'Cukup' => 'bg-yellow-100 text-yellow-800',
                                default => 'bg-blue-100 text-blue-800'
                            };
                        @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $statusClass }}">
                            {{ $rekap['status'] }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 3 + count($aspeks) }}" class="px-4 py-8 text-center text-gray-500">
                        Belum ada data santri
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

        {{-- ================= INFO FOOTER ================= --}}
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-md mt-4">
            <p class="text-sm text-blue-700 font-medium mb-2">Keterangan:</p>
            <ul class="text-xs text-blue-600 space-y-1">
                <li><span class="font-semibold">• Status Hitung SPK:</span> Belum diproses SPK</li>
                <li><span class="font-semibold">• Kandidat Terbaik SPK:</span> Hasil ranking metode SAW</li>
                <li><span class="font-semibold">• Tidak memilih mapel ini:</span> Santri tidak memiliki nilai sama sekali</li>
                <li><span class="font-semibold">• Cukup:</span> Santri peringkat 11 ke bawah</li>
            </ul>
        </div>
    </div>
</main>
<script>
document.addEventListener('livewire:init', () => {
    Livewire.on('spk-completed', () => {
        // Auto refresh data setelah SPK selesai
        @this.call('loadData');
    });
});
</script>
