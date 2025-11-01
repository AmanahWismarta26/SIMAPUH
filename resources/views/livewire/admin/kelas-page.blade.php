<main class="main-content flex-1 p-3 md:p-4 lg:p-5 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto bg-gray-50">
        {{-- ================= ALERT ERROR DUPLIKASI ================= --}}
        @if($showDuplicateError)
            <div class="mb-4 md:mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-md relative" 
                 x-data="{ show: true }" 
                 x-show="show"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform -translate-y-2"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform translate-y-0"
                 x-transition:leave-end="opacity-0 transform -translate-y-2">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-red-700 font-medium">
                            {{ $duplicateErrorMessage }}
                        </p>
                        <p class="mt-2 text-sm text-red-600">
                            Silakan gunakan nama kelas yang berbeda atau periksa kelas yang sudah ada.
                        </p>
                    </div>
                    <div class="ml-auto pl-3">
                        <div class="-mx-1.5 -my-1.5">
                            <button wire:click="closeError" class="inline-flex bg-red-50 rounded-md p-1.5 text-red-500 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-red-50 focus:ring-red-600">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- ================= HEADER ================= --}}
        <div class="mb-3 md:mb-4">
            <h1 class="text-xl md:text-2xl font-bold text-gray-800 flex items-center">
                <svg class="w-5 h-5 md:w-6 md:h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                Manajemen Kelas
            </h1>
            <p class="text-sm md:text-base text-gray-600 mt-1">Kelola data kelas dan jenjang pendidikan</p>
        </div>

        {{-- ================= FORM SECTION ================= --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 md:p-4 mb-3 md:mb-4">

            <div class="border-b border-gray-200 pb-3 md:pb-4 mb-4 md:mb-6">
                <h2 class="text-base md:text-lg font-medium text-gray-800">Form Kelas</h2>
                <p class="text-xs md:text-sm text-gray-600 mt-1">Tambahkan atau edit data kelas</p>
            </div>

            <form wire:submit.prevent="simpan" class="space-y-4 md:space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
                    {{-- Nama Kelas --}}
                    <div>
                        <label for="nama_kelas" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Nama Kelas</label>
                        <input wire:model.defer="nama_kelas" type="text" id="nama_kelas"
                            class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Masukkan nama kelas" />
                        @error('nama_kelas') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Jenjang --}}
                    <div>
                        <label for="jenjang" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Jenjang</label>
                        <select wire:model.lazy="jenjang_id" id="jenjang"
                            class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Jenjang</option>
                            @foreach($jenjangs as $jenjang)
                                <option value="{{ $jenjang->id }}">{{ $jenjang->nama }}</option>
                            @endforeach
                        </select>
                        @error('jenjang_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Tingkatan --}}
                    <div>
                        <label for="tingkatan" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select wire:model="tingkatan_id" id="tingkatan"
                            class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Kategori</option>
                            @foreach ($filteredTingkatans as $tingkatan)
                                <option value="{{ $tingkatan->id }}">{{ $tingkatan->nama }}</option>
                            @endforeach
                        </select>
                        @error('tingkatan_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Periode --}}
                    <div>
                        <label for="periode" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Periode</label>
                        <select wire:model.defer="periode_id" id="periode"
                            class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Periode</option>
                            @foreach($periodes as $periode)
                                <option value="{{ $periode->id }}">{{ $periode->nama }} ({{ $periode->tahun }})</option>
                            @endforeach
                        </select>
                        @error('periode_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Checkbox Options --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4 pt-2">
                    <label class="flex items-center space-x-2 md:space-x-3">
                        <input type="checkbox" wire:model.defer="is_active" 
                               class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500" />
                        <span class="text-xs md:text-sm font-medium text-gray-700">Aktif</span>
                    </label>
                    <!-- <label class="flex items-center space-x-2 md:space-x-3">
                        <input type="checkbox" wire:model.defer="is_excluded_from_ranking" 
                               class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500" />
                        <span class="text-xs md:text-sm font-medium text-gray-700">Kecualikan dari Ranking</span>
                    </label> -->
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3 pt-3 md:pt-4">
                    <button type="submit"
                        class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm md:text-base font-medium rounded-lg transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan
                    </button>
                    <button type="button" wire:click="resetForm" 
                            class="inline-flex items-center justify-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white text-sm md:text-base font-medium rounded-lg transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Reset
                    </button>
                </div>
            </form>
        </div>

        {{-- ================= TABLE SECTION ================= --}}
        <div class="bg-white rounded-lg md:rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 md:px-6 md:py-4 border-b border-gray-200 bg-gray-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                <h2 class="text-base md:text-lg font-medium text-gray-800">Daftar Kelas</h2>
                <div class="text-xs md:text-sm text-gray-600 bg-gray-100 px-2 py-1 md:px-3 md:py-1 rounded-full">
                    Total: {{ $dataKelas->total() }} kelas
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-2 md:px-6 md:py-3">Kelas</th>
                            <th class="px-4 py-2 md:px-6 md:py-3 hidden sm:table-cell">Jenjang</th>
                            <th class="px-4 py-2 md:px-6 md:py-3">Kategori</th>
                            <th class="px-4 py-2 md:px-6 md:py-3 hidden lg:table-cell">Periode</th>
                            <th class="px-4 py-2 md:px-6 md:py-3 text-center">Status</th>
                            <th class="px-4 py-2 md:px-6 md:py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($dataKelas as $kelas)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    <div class="font-medium text-gray-900 text-sm md:text-base">{{ $kelas->nama_kelas }}</div>
                                    <div class="text-xs text-gray-500 mt-1 sm:hidden">{{ $kelas->tingkatan->jenjang->nama ?? '-' }}</div>
                                    <div class="text-xs text-gray-500 mt-1 lg:hidden">{{ $kelas->periode->nama ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4 hidden sm:table-cell">
                                    <span class="text-gray-600 text-sm">{{ $kelas->tingkatan->jenjang->nama ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    <span class="text-gray-600 text-sm">{{ $kelas->tingkatan->nama ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4 hidden lg:table-cell">
                                    <span class="text-gray-600 text-sm">{{ $kelas->periode->nama ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $kelas->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $kelas->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    <div class="flex flex-col sm:flex-row sm:justify-center sm:space-x-2 space-y-1 sm:space-y-0">
                                        <button wire:click="edit({{ $kelas->id }})"
                                            class="inline-flex items-center justify-center px-2 py-1.5 md:px-3 md:py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded transition-colors duration-200">
                                            <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                            Edit
                                        </button>

                                        <button wire:click="delete({{ $kelas->id }})"
                                            class="inline-flex items-center justify-center px-2 py-1.5 md:px-3 md:py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded transition-colors duration-200">
                                            <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            Hapus
                                        </button>

                                        <a href="{{ route('admin.kelas.santri', $kelas->id) }}"
                                            class="inline-flex items-center justify-center px-2 py-1.5 md:px-3 md:py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded transition-colors duration-200">
                                            <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            </svg>
                                            Santri
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 md:px-6 md:py-12 text-center">
                                    <svg class="w-12 h-12 md:w-16 md:h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    <h3 class="mt-3 text-base md:text-lg font-medium text-gray-900">Belum ada data kelas</h3>
                                    <p class="mt-1 text-xs md:text-sm text-gray-500">Mulai dengan menambahkan kelas baru</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($dataKelas->hasPages())
                <div class="px-4 py-3 md:px-6 md:py-4 border-t border-gray-200 bg-gray-50">
                    {{ $dataKelas->links() }}
                </div>
            @endif
        </div>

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