<main class="main-content flex-1 p-3 md:p-4 lg:p-5 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto bg-gray-50">
        {{-- ================= HEADER ================= --}}
        <div class="mb-3 md:mb-4">
            <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-3 md:gap-4">
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-gray-800 flex items-center">
                        <svg class="w-5 h-5 md:w-6 md:h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Hasil SAW
                    </h1>
                    <p class="text-sm md:text-base text-gray-600 mt-1">Kelola dan finalisasi hasil perhitungan SPK dengan metode SAW</p>
                </div>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 max-w-md">
                    <div class="flex items-start">
                        <svg class="w-4 h-4 md:w-5 md:h-5 text-blue-600 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="text-xs md:text-sm text-blue-700">Untuk melakukan perhitungan baru, silakan kunjungi menu <strong>Proses SPK</strong></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= ALERTS ================= --}}
        @if (session()->has('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-3 py-2 md:px-4 md:py-3 rounded-lg mb-4 md:mb-6 flex items-center">
                <svg class="w-4 h-4 md:w-5 md:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-sm md:text-base">{{ session('success') }}</span>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-3 py-2 md:px-4 md:py-3 rounded-lg mb-4 md:mb-6 flex items-center">
                <svg class="w-4 h-4 md:w-5 md:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-sm md:text-base">{{ session('error') }}</span>
            </div>
        @endif

        {{-- ================= FILTERS ================= --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 md:p-4 mb-3 md:mb-4">
            <div class="border-b border-gray-200 pb-3 md:pb-4 mb-4 md:mb-6">
                <h2 class="text-base md:text-lg font-medium text-gray-800">Filter Data</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
                {{-- Kelas --}}
                <div>
                    <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Kelas</label>
                    <select wire:model.live="selectedKelas" class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Kelas</option>
                        @foreach ($kelasList as $kelas)
                            <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Mata Pelajaran --}}
                <div>
                    <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Mata Pelajaran</label>
                    <select wire:model.live="selectedMapel" class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Mapel</option>
                        @foreach ($mapelList as $mapel)
                            <option value="{{ $mapel->id }}">{{ $mapel->nama }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Periode --}}
                <div>
                    <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Periode</label>
                    <select wire:model.live="selectedPeriode" class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Periode</option>
                        @foreach ($periodeList as $periode)
                            <option value="{{ $periode['value'] }}">{{ $periode['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select wire:model.live="selectedStatus" class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Status</option>
                        <option value="DRAFT">Draft</option>
                        <option value="FINALIZED">Finalized</option>
                    </select>
                </div>
            </div>

            <div class="mt-3 md:mt-4">
                <button wire:click="resetFilters" class="text-xs md:text-sm text-blue-600 hover:text-blue-800 inline-flex items-center">
                    <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Reset Filter
                </button>
            </div>
        </div>

        {{-- ================= RESULTS TABLE ================= --}}
        <div class="bg-white rounded-lg md:rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 md:px-6 md:py-4 border-b border-gray-200 bg-gray-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                <h2 class="text-base md:text-lg font-medium text-gray-800">Daftar Hasil SPK</h2>
                <div class="text-xs md:text-sm text-gray-600 bg-gray-100 px-2 py-1 md:px-3 md:py-1 rounded-full">
                    Total: {{ $hasilSpkList->total() }} hasil
                </div>
            </div>

            <div class="p-3 md:p-4">
                @if ($hasilSpkList->count() > 0)
                    <div class="overflow-x-auto rounded-lg">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-100 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <th class="px-4 py-2 md:px-4 md:py-3">No</th>
                                    <th class="px-4 py-2 md:px-4 md:py-3">Kelas</th>
                                    <th class="px-4 py-2 md:px-4 md:py-3">Mata Pelajaran</th>
                                    <th class="px-4 py-2 md:px-4 md:py-3">Periode</th>
                                    <th class="px-4 py-2 md:px-4 md:py-3">Jumlah Santri</th>
                                    <th class="px-4 py-2 md:px-4 md:py-3">Status</th>
                                    <th class="px-4 py-2 md:px-4 md:py-3">Dibuat</th>
                                    <th class="px-4 py-2 md:px-4 md:py-3">Aksi</th>
                                    <th class="px-4 py-2 md:px-4 md:py-3 text-center">Lihat PDF</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($hasilSpkList as $index => $hasil)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="px-4 py-3 md:px-4 md:py-3 whitespace-nowrap">{{ $hasilSpkList->firstItem() + $index }}</td>
                                        <td class="px-4 py-3 md:px-4 md:py-3 whitespace-nowrap">
                                            <span class="font-medium text-gray-900 text-sm md:text-base">{{ $hasil->kelas->nama_kelas ?? '-' }}</span>
                                        </td>
                                        <td class="px-4 py-3 md:px-4 md:py-3 text-sm md:text-base">{{ $hasil->mapel->nama ?? '-' }}</td>
                                        <td class="px-4 py-3 md:px-4 md:py-3 whitespace-nowrap text-sm md:text-base">
                                            {{-- ✅ ALIGNED: Using the pre-formatted property from the component --}}
                                            {{ $hasil->periode_display }}
                                        </td>
                                        <td class="px-4 py-3 md:px-4 md:py-3 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{-- ✅ ALIGNED: Using `details_count` for better performance --}}
                                                {{ $hasil->details_count }} santri
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 md:px-4 md:py-3 whitespace-nowrap">
                                            @if ($hasil->status === 'DRAFT')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    Draft
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    Finalized
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 md:px-4 md:py-3 whitespace-nowrap text-xs md:text-sm text-gray-500">
                                            {{ $hasil->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-4 py-3 md:px-4 md:py-3 whitespace-nowrap">
                                            <div class="flex flex-col sm:flex-row sm:justify-center sm:space-x-2 space-y-1 sm:space-y-0">
                                                <button wire:click="showDetail({{ $hasil->id }})"
                                                        class="inline-flex items-center justify-center px-2 py-1.5 md:px-3 md:py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded transition-colors duration-200"
                                                        title="Lihat Detail">
                                                    <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                    Detail
                                                </button>

                                                @if ($hasil->status === 'DRAFT')
                                                    <button wire:click="confirmFinalization({{ $hasil->id }})"
                                                            class="inline-flex items-center justify-center px-2 py-1.5 md:px-3 md:py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded transition-colors duration-200"
                                                            title="Finalisasi">
                                                        <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                        Finalisasi
                                                    </button>
                                                    <button wire:click="deleteResult({{ $hasil->id }})"
                                                            class="inline-flex items-center justify-center px-2 py-1.5 md:px-3 md:py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded transition-colors duration-200"
                                                            onclick="return confirm('Yakin hapus hasil ini?')"
                                                            title="Hapus">
                                                        <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                        Hapus
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                        
                                        <td class="px-4 py-3 md:px-4 md:py-3 whitespace-nowrap text-center">
                                            @if($hasil->dokumen_path)
                                                <a href="{{ asset('storage/'.$hasil->dokumen_path) }}" 
                                                   target="_blank" 
                                                   class="inline-flex items-center justify-center px-2 py-1.5 md:px-3 md:py-1.5 bg-purple-600 hover:bg-purple-700 text-white text-xs font-medium rounded transition-colors duration-200">
                                                    <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                    Lihat PDF
                                                </a>
                                            @else
                                                <button wire:click="generatePdf({{ $hasil->id }})"
                                                        class="inline-flex items-center justify-center px-2 py-1.5 md:px-3 md:py-1.5 bg-gray-500 hover:bg-gray-600 text-white text-xs font-medium rounded transition-colors duration-200">
                                                    <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                    Generate PDF
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 md:mt-6 border-t pt-3 md:pt-4">
                        {{ $hasilSpkList->links() }}
                    </div>
                @else
                    <div class="px-4 py-8 md:px-6 md:py-12 text-center">
                        <svg class="w-12 h-12 md:w-16 md:h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        <h3 class="mt-3 text-base md:text-lg font-medium text-gray-900">Belum ada hasil SPK</h3>
                        <p class="mt-1 text-xs md:text-sm text-gray-500 max-w-xl mx-auto">
                            Lakukan perhitungan SPK di menu <strong>Proses SPK</strong> terlebih dahulu.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- ================= DETAIL MODAL ================= --}}
        @if ($showDetailModal)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-lg md:rounded-xl shadow-xl w-full max-w-6xl max-h-[90vh] overflow-hidden flex flex-col">
                    <div class="px-4 py-3 md:px-6 md:py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                        <h3 class="text-base md:text-lg font-semibold text-gray-800">
                            Detail Hasil SPK - {{ $selectedHasilSpk->kelas->nama_kelas ?? '' }}
                            ({{ $selectedHasilSpk->mapel->nama ?? '' }})
                        </h3>
                        <button wire:click="closeDetailModal" class="text-gray-400 hover:text-gray-600 rounded-full p-1">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="p-4 md:p-6 overflow-y-auto flex-grow">
                        <div class="mb-3 md:mb-4 text-xs md:text-sm text-gray-600">
                            Periode: 
                            @if($selectedHasilSpk->periode)
                                {{ $selectedHasilSpk->periode->nama ?? '' }} {{ $selectedHasilSpk->periode->tahun ?? '' }}
                            @else
                                {{ $selectedHasilSpk->created_at->format('F Y') }}
                            @endif
                        </div>
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-800 text-white">
                                        <th class="text-left py-2 md:py-3 px-3 md:px-4 text-xs md:text-sm">Ranking</th>
                                        <th class="text-left py-2 md:py-3 px-3 md:px-4 text-xs md:text-sm">NIS</th>
                                        <th class="text-left py-2 md:py-3 px-3 md:px-4 text-xs md:text-sm">Nama Santri</th>
                                        <th class="text-left py-2 md:py-3 px-3 md:px-4 text-xs md:text-sm">Skor Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- ✅ ALIGNED: Looping through the mapped array from the component --}}
                                    @foreach ($hasilSpkDetails as $detail)
                                        <tr class="{{ $detail['ranking'] <= 3 ? 'bg-yellow-50' : 'hover:bg-gray-50' }} border-b transition-colors duration-150">
                                            <td class="py-2 md:py-3 px-3 md:px-4 text-center">
                                                <span class="font-bold">
                                                    @if ($detail['ranking'] == 1)
                                                        <span class="inline-flex items-center justify-center w-5 h-5 md:w-6 md:h-6 bg-yellow-400 text-yellow-900 rounded-full text-xs">1</span>
                                                    @elseif ($detail['ranking'] == 2)
                                                        <span class="inline-flex items-center justify-center w-5 h-5 md:w-6 md:h-6 bg-gray-300 text-gray-900 rounded-full text-xs">2</span>
                                                    @elseif ($detail['ranking'] == 3)
                                                        <span class="inline-flex items-center justify-center w-5 h-5 md:w-6 md:h-6 bg-yellow-700 text-white rounded-full text-xs">3</span>
                                                    @else 
                                                        {{ $detail['ranking'] }}
                                                    @endif
                                                </span>
                                            </td>
                                            {{-- Accessing array keys instead of object properties --}}
                                            <td class="py-2 md:py-3 px-3 md:px-4 text-xs md:text-sm">{{ $detail['nisn'] }}</td>
                                            <td class="py-2 md:py-3 px-3 md:px-4 font-medium text-xs md:text-sm">{{ $detail['nama'] }}</td>
                                            <td class="py-2 md:py-3 px-3 md:px-4 text-right font-semibold text-xs md:text-sm">{{ number_format($detail['skor_spk'], 4) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="px-4 py-3 md:px-6 md:py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row sm:justify-end sm:space-x-3 space-y-2 sm:space-y-0">
                        <button wire:click="closeDetailModal" class="inline-flex items-center justify-center px-3 py-2 bg-gray-500 hover:bg-gray-600 text-white text-xs md:text-sm font-medium rounded-lg transition-colors duration-200">
                            Tutup
                        </button>
                        @if ($selectedHasilSpk->status === 'DRAFT')
                            <button wire:click="confirmFinalization({{ $selectedHasilSpk->id }})"
                                    class="inline-flex items-center justify-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-xs md:text-sm font-medium rounded-lg transition-colors duration-200">
                                <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Finalisasi Hasil
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- ================= CONFIRM FINALIZATION MODAL ================= --}}
        @if ($showConfirmFinalizationModal)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-lg md:rounded-xl shadow-xl w-full max-w-md">
                    <div class="px-4 py-3 md:px-6 md:py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                        <h3 class="text-base md:text-lg font-semibold text-gray-800">Konfirmasi Finalisasi</h3>
                        <button wire:click="cancelFinalization" class="text-gray-400 hover:text-gray-600 rounded-full p-1">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="p-4 md:p-6">
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 md:p-4 mb-3 md:mb-4">
                            <div class="font-medium text-yellow-800 mb-2 flex items-center text-xs md:text-sm">
                                <svg class="w-4 h-4 md:w-5 md:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                Perhatian!
                            </div>
                            <div class="text-yellow-700 text-xs md:text-sm">
                                <p class="mb-2">Setelah difinalisasi:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Status akan berubah menjadi <strong>FINALIZED</strong></li>
                                    {{-- ✅ ALIGNED: Corrected text to match the logic (all santri are saved) --}}
                                    <li><strong>Semua santri</strong> dari hasil ini akan masuk ke <strong>Rekap Nilai</strong></li>
                                    <li>Data <strong>tidak dapat diubah</strong> atau dihapus lagi</li>
                                </ul>
                            </div>
                        </div>
                        <p class="text-gray-700 mb-2 text-xs md:text-sm">
                            Yakin ingin memfinalisasi hasil SPK untuk:
                        </p>
                        <p class="font-semibold text-gray-900 text-xs md:text-sm">
                            {{ $selectedHasilSpk->kelas->nama_kelas ?? '' }} - 
                            {{ $selectedHasilSpk->mapel->nama ?? '' }} 
                            @if($selectedHasilSpk->periode)
                                ({{ $selectedHasilSpk->periode->nama ?? '' }} {{ $selectedHasilSpk->periode->tahun ?? '' }})
                            @else
                                ({{ $selectedHasilSpk->created_at->format('F Y') }})
                            @endif
                        </p>
                    </div>
                    <div class="px-4 py-3 md:px-6 md:py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row sm:justify-end sm:space-x-3 space-y-2 sm:space-y-0">
                        <button wire:click="cancelFinalization" class="inline-flex items-center justify-center px-3 py-2 bg-gray-500 hover:bg-gray-600 text-white text-xs md:text-sm font-medium rounded-lg transition-colors duration-200">
                            Batal
                        </button>
                        <button wire:click="finalizeResult" class="inline-flex items-center justify-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-xs md:text-sm font-medium rounded-lg transition-colors duration-200">
                            <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Ya, Finalisasi
                        </button>
                    </div>
                </div>
            </div>
        @endif

        {{-- ================= LOADING SPINNER ================= --}}
        <div wire:loading class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg md:rounded-xl p-4 md:p-6 flex items-center">
                <div class="animate-spin rounded-full h-6 w-6 md:h-8 md:w-8 border-b-2 border-blue-600 mr-3"></div>
                <span class="text-sm md:text-base text-gray-700">Memproses...</span>
            </div>
        </div>

        {{-- ================= ALPINE JS SCRIPT ================= --}}
        <script>
            document.addEventListener('livewire:initialized', () => {
                Livewire.on('scroll-to-top', () => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            });
        </script>
    </div>
</main>