<main class="main-content flex-1 p-3 md:p-4 lg:p-5 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto bg-gray-50">

        {{-- ================= HEADER ================= --}}
        <div class="mb-3 md:mb-4">
            <h1 class="text-xl md:text-2xl font-bold text-gray-800 flex items-center">
                <svg class="w-5 h-5 md:w-6 md:h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Proses SPK - Metode SAW
            </h1>
            <p class="text-sm md:text-base text-gray-600 mt-1">
                Sistem Pendukung Keputusan dengan Simple Additive Weighting
            </p>
        </div>

        {{-- ================= INFO KANDIDAT ================= --}}
        <div class="mb-4 md:mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-md shadow-md">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700 font-medium">
                        Total {{ count($alternatif ?? []) }} santri dengan nilai aspek lengkap
                    </p>
                    <p class="mt-2 text-sm text-blue-600">
                        Semua santri pada kelas & mapel ini diproses dengan metode SAW menggunakan aspek penilaian yang berlaku.
                    </p>
                </div>
            </div>
        </div>

        {{-- ================= KELOLA KRITERIA ================= --}}
       <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 md:p-4 mb-6">
    <div class="flex items-center justify-between border-b border-gray-200 pb-3 mb-4">
        <div>
            <h2 class="text-base md:text-lg font-medium text-gray-800">Daftar Kriteria Penilaian</h2>
            <!-- <p class="text-xs md:text-sm text-gray-600 mt-1">
                Kriteria diambil langsung dari <code>aspek_penilaians</code> untuk periode & kelas ini
            </p> -->
        </div>
        <button wire:click="resetForm" 
                class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg">
            + Tambah
        </button>
    </div>

{{-- FORM TAMBAH / EDIT --}}
@if($showForm)
<div class="mb-4 bg-gray-50 p-3 rounded-lg border border-gray-200">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <div>
            <label class="text-xs text-gray-600">Nama Aspek</label>
            <input type="text" wire:model.defer="nama_aspek" class="w-full border-gray-300 rounded-md text-sm">
            @error('nama_aspek') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="text-xs text-gray-600">Bobot</label>
            <input type="number" step="0.01" wire:model.defer="bobot" class="w-full border-gray-300 rounded-md text-sm">
            @error('bobot') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="text-xs text-gray-600">Tipe</label>
            <select wire:model.defer="tipe" class="w-full border-gray-300 rounded-md text-sm">
                <option value="benefit">Benefit</option>
                <option value="cost">Cost</option>
            </select>
        </div>

        <div>
            <label class="text-xs text-gray-600">Skala Max</label>
            <input type="number" wire:model.defer="skala_max" class="w-full border-gray-300 rounded-md text-sm">
        </div>
    </div>

    <div class="mt-3 flex justify-end space-x-2">
        <button wire:click="$set('showForm', false)" 
                class="px-3 py-1 bg-gray-200 text-gray-700 text-xs rounded-lg">
            Batal
        </button>
        <button wire:click="saveAspek" 
                class="px-3 py-1 bg-green-600 text-white text-xs rounded-lg">
            Simpan
        </button>
    </div>
</div>
@endif

    {{-- TABEL --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-100 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    <th class="px-4 py-2">Nama Aspek</th>
                    <th class="px-4 py-2 text-center">Bobot</th>
                    <th class="px-4 py-2 text-center">Tipe</th>
                    <th class="px-4 py-2 text-center">Skala</th>
                    <th class="px-4 py-2 text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($kriteria ?? [] as $k)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $k->nama_aspek }}</td>
                        <td class="px-4 py-3 text-center">{{ number_format($k->bobot, 2) }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded text-xs font-medium {{ $k->tipe === 'benefit' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ ucfirst($k->tipe) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">{{ $k->skala_max ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            <button wire:click="editAspek({{ $k->id }})" class="text-blue-600 hover:text-blue-800 text-xs font-medium">Edit</button>
                            <button wire:click="deleteAspek({{ $k->id }})" onclick="confirm('Hapus aspek ini?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-800 text-xs font-medium ml-2">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada kriteria</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


        {{-- ================= TABEL NILAI SANTRI ================= --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 md:p-4 mb-6">
            <div class="border-b border-gray-200 pb-3 mb-4">
                <h2 class="text-base md:text-lg font-medium text-gray-800">Nilai Santri per Kriteria</h2>
                <!-- <p class="text-xs md:text-sm text-gray-600 mt-1">Nilai otomatis ditarik dari tabel <code>nilai_santris</code></p> -->
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-2">No</th>
                            <th class="px-4 py-2">Nama Santri</th>
                            @foreach($kriteria ?? [] as $k)
                                <th class="px-4 py-2 text-center">{{ $k->nama_aspek }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($alternatif ?? [] as $i => $alt)
                            <tr>
                                <td class="px-4 py-3 text-center">{{ $i+1 }}</td>
                                <td class="px-4 py-3 font-medium">{{ $alt['nama'] }}</td>
                                @foreach($kriteria ?? [] as $k)
                                    <td class="px-4 py-3 text-center">
                                        {{ $nilaiAlternatif[$alt['id']][$k->id] ?? '-' }}
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 2 + (count($kriteria ?? [])) }}" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada data nilai
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="button" wire:click="hitungSaw"
                        class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg">
                    Hitung SAW
                </button>
            </div>
        </div>

        {{-- ================= HASIL NORMALISASI ================= --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="px-4 py-3 border-b border-gray-200 bg-green-50">
                <h2 class="text-base font-medium text-green-800">Nilai Normalisasi</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-xs text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-2">No</th>
                            <th class="px-4 py-2">Nama Santri</th>
                            @foreach($kriteria ?? [] as $k)
                                <th class="px-4 py-2 text-center">{{ $k->nama_aspek }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($alternatif ?? [] as $i => $alt)
                            <tr>
                                <td class="px-4 py-3 text-center">{{ $i+1 }}</td>
                                <td class="px-4 py-3">{{ $alt['nama'] }}</td>
                                @foreach($kriteria ?? [] as $k)
                                    <td class="px-4 py-3 text-center">
                                        {{ isset($alt['normalisasi'][$k->id]) ? number_format($alt['normalisasi'][$k->id],3) : '-' }}
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 2 + (count($kriteria ?? [])) }}" class="px-4 py-6 text-center">Belum ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ================= HASIL TERBOBOT ================= --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="px-4 py-3 border-b border-gray-200 bg-green-50">
                <h2 class="text-base font-medium text-green-800">Nilai Normalisasi Terbobot</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-xs text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-2">No</th>
                            <th class="px-4 py-2">Nama Santri</th>
                            @foreach($kriteria ?? [] as $k)
                                <th class="px-4 py-2 text-center">{{ $k->nama_aspek }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alternatif ?? [] as $i => $alt)
                            <tr>
                                <td class="px-4 py-3 text-center">{{ $i+1 }}</td>
                                <td class="px-4 py-3">{{ $alt['nama'] }}</td>
                                @foreach($kriteria ?? [] as $k)
                                    <td class="px-4 py-3 text-center">
                                        {{ isset($alt['terbobot'][$k->id]) ? number_format($alt['terbobot'][$k->id],3) : '-' }}
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 2 + (count($kriteria ?? [])) }}" class="px-4 py-6 text-center">Belum ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ================= HASIL RANKING ================= --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 bg-blue-50">
                <h2 class="text-base font-medium text-blue-800">Hasil Perankingan - Skor SAW</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-xs text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-2">Ranking</th>
                            <th class="px-4 py-2">Nama Santri</th>
                            <th class="px-4 py-2 text-center">Skor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alternatif ?? [] as $alt)
                            <tr>
                                <td class="px-4 py-3 text-center font-bold">{{ $alt['ranking'] }}</td>
                                <td class="px-4 py-3">{{ $alt['nama'] }}</td>
                                <td class="px-4 py-3 text-center">
                                    {{ isset($alt['skor']) ? number_format($alt['skor'],3) : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center">Belum ada hasil</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        window.livewire.on('notify', e => alert(e.message))
    </script>
</main>
