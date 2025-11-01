<main class="main-content flex-1 p-3 md:p-4 lg:p-5 bg-gray-50 min-h-screen max-w-7xl mx-auto">
    <div class="max-w-7xl mx-auto bg-gray-50">
        {{-- ================= HEADER ================= --}}
        <div class="mb-3 md:mb-4">
            <h1 class="text-xl md:text-2xl font-bold text-gray-800 flex items-center">
                <svg class="w-5 h-5 md:w-6 md:h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                Daftar Santri - Kelas {{ $kelas->nama_kelas }}
            </h1>
            <p class="text-sm md:text-base text-gray-600 mt-1">Kelola data santri di kelas ini</p>
        </div>

        {{-- ================= ACTION BUTTONS ================= --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 md:p-4 mb-3 md:mb-4">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 md:gap-4">
                <div class="flex flex-wrap gap-2">
                    <!-- Tombol Tambah Santri Manual -->
                    <!-- Gunakan ini jika pakai openAddForm method -->
<button wire:click="openAddForm"
       class="inline-flex items-center px-3 py-1.5 md:px-4 md:py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs md:text-sm font-medium rounded transition-colors duration-200">
    <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
    </svg>
    Tambah Santri
</button>
                    <a href="{{ route('admin.kelas.santri.export', $kelas->id) }}"
                       class="inline-flex items-center px-3 py-1.5 md:px-4 md:py-2 bg-green-600 hover:bg-green-700 text-white text-xs md:text-sm font-medium rounded transition-colors duration-200">
                        <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Export Excel
                    </a>

                    <a href="{{ route('admin.kelas.santri.template') }}"
                       class="inline-flex items-center px-3 py-1.5 md:px-4 md:py-2 bg-gray-600 hover:bg-gray-700 text-white text-xs md:text-sm font-medium rounded transition-colors duration-200">
                        <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download Template
                    </a>
                </div>

                <form action="{{ route('admin.kelas.santri.import', $kelas->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2">
                    @csrf
                    <label class="flex-1 relative">
                        <input type="file" name="file" required 
                               class="w-full text-xs md:text-sm text-gray-500 file:mr-2 file:py-1.5 file:px-3 md:file:py-2 md:file:px-4 file:rounded file:border-0 file:text-xs md:file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                    </label>
                    <button type="submit"
                            class="inline-flex items-center px-3 py-1.5 md:px-4 md:py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs md:text-sm font-medium rounded transition-colors duration-200">
                        <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                        </svg>
                        Import
                    </button>
                </form>
            </div>
        </div>

        {{-- ================= SEARCH BAR ================= --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 md:p-4 mb-3 md:mb-4">
            <div class="flex flex-col sm:flex-row gap-3 md:gap-4 items-center justify-between">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 md:h-5 md:w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        wire:model.live="search" 
                        placeholder="Cari santri berdasarkan nama atau NISN..." 
                        class="w-full pl-9 pr-4 py-2 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    />
                </div>
                
                <div class="flex items-center space-x-2">
                    <!-- <span class="text-xs md:text-sm text-gray-600 whitespace-nowrap">Filter:</span> -->
                    <!-- <select wire:model.live="genderFilter" class="px-2 py-1.5 md:px-3 md:py-2 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Gender</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select> -->
                </div>
            </div>
            
            {{-- Search Info --}}
            @if($search || $genderFilter)
            <div class="mt-3 md:mt-4 flex items-center justify-between">
                <p class="text-xs md:text-sm text-gray-600">
                    Hasil pencarian: 
                    @if($search)
                        <span class="font-medium">"{{ $search }}"</span>
                    @endif
                    @if($search && $genderFilter)
                        <span> dan </span>
                    @endif
                    @if($genderFilter)
                        <span class="font-medium">{{ $genderFilter == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    @endif
                </p>
                <button 
                    wire:click="resetFilters" 
                    class="text-xs md:text-sm text-blue-600 hover:text-blue-800 flex items-center"
                >
                    <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Reset Filter
                </button>
            </div>
            @endif
        </div>

        {{-- ================= SANTRI TABLE ================= --}}
        <div class="bg-white rounded-lg md:rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 md:px-6 md:py-4 border-b border-gray-200 bg-gray-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                <h3 class="text-base md:text-lg font-medium text-gray-800">Daftar Santri</h3>
                <div class="text-xs md:text-sm text-gray-600 bg-gray-100 px-2 py-1 md:px-3 md:py-1 rounded-full">
                    Total: {{ $santris->total() }} santri
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-2 md:px-6 md:py-3 cursor-pointer" wire:click="sortBy('nama')">
                                <div class="flex items-center">
                                    <span>Nama</span>
                                    @if($sortField === 'nama')
                                        <svg class="w-3 h-3 md:w-4 md:h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                        </svg>
                                    @endif
                                </div>
                            </th>
                            <th class="px-4 py-2 md:px-6 md:py-3 cursor-pointer" wire:click="sortBy('nisn')">
                                <div class="flex items-center">
                                    <span>NISN</span>
                                    @if($sortField === 'nisn')
                                        <svg class="w-3 h-3 md:w-4 md:h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                        </svg>
                                    @endif
                                </div>
                            </th>
                            <th class="px-4 py-2 md:px-6 md:py-3">Gender</th>
                            <th class="px-4 py-2 md:px-6 md:py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($santris as $santri)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    <div class="font-medium text-gray-900 text-sm md:text-base">{{ $santri->nama }}</div>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    <span class="text-gray-600 text-sm">{{ $santri->nisn }}</span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $santri->gender === 'L' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                                        {{ $santri->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    <div class="flex flex-col sm:flex-row sm:justify-center sm:space-x-2 space-y-1 sm:space-y-0">
                                        <button wire:click="edit({{ $santri->id }})"
                                            class="inline-flex items-center justify-center px-2 py-1.5 md:px-3 md:py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded transition-colors duration-200">
                                            <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                            Edit
                                        </button>

                                        <button wire:click="confirmDelete({{ $santri->id }})"
                                            class="inline-flex items-center justify-center px-2 py-1.5 md:px-3 md:py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded transition-colors duration-200">
                                            <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 md:px-6 md:py-12 text-center">
                                    <svg class="w-12 h-12 md:w-16 md:h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <h3 class="mt-3 text-base md:text-lg font-medium text-gray-900">
                                        @if($search || $genderFilter)
                                            Santri tidak ditemukan
                                        @else
                                            Belum ada santri di kelas ini
                                        @endif
                                    </h3>
                                    <p class="mt-1 text-xs md:text-sm text-gray-500">
                                        @if($search || $genderFilter)
                                            Coba gunakan kata kunci lain atau <button wire:click="resetFilters" class="text-blue-600 hover:text-blue-800">reset filter</button>
                                        @else
                                            Mulai dengan menambahkan santri baru
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($santris->hasPages())
                <div class="px-4 py-3 md:px-6 md:py-4 border-t border-gray-200 bg-gray-50">
                    {{ $santris->links() }}
                </div>
            @endif
        </div>

         {{-- ================= ADD SANTRI MODAL ================= --}}
        @if($showAddForm)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-lg md:rounded-xl shadow-xl w-full max-w-md">
                    <div class="px-4 py-3 md:px-6 md:py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                        <h3 class="text-base md:text-lg font-semibold text-gray-800">Tambah Santri Manual</h3>
                        <button wire:click="cancelAdd" class="text-gray-400 hover:text-gray-600 rounded-full p-1">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <form wire:submit.prevent="addSantri" class="p-4 md:p-6 space-y-4">
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Nama</label>
                            <input type="text" wire:model.defer="newNama" 
                                   class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                            @error('newNama') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">NISN</label>
                            <input type="text" wire:model.defer="newNisn" 
                                   class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                            @error('newNisn') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Gender</label>
                            <select wire:model.defer="newGender" 
                                    class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Pilih Gender</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                            @error('newGender') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex justify-end space-x-2 md:space-x-3 pt-4">
                            <button type="button" wire:click="cancelAdd" 
                                    class="px-3 py-1.5 md:px-4 md:py-2 bg-gray-500 hover:bg-gray-600 text-white text-xs md:text-sm font-medium rounded transition-colors duration-200">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="px-3 py-1.5 md:px-4 md:py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs md:text-sm font-medium rounded transition-colors duration-200 inline-flex items-center">
                                <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- ================= DELETE CONFIRMATION MODAL ================= --}}
        @if($confirmingDelete)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-lg md:rounded-xl shadow-xl w-full max-w-md">
                    <div class="px-4 py-3 md:px-6 md:py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                        <h3 class="text-base md:text-lg font-semibold text-gray-800">Konfirmasi Hapus</h3>
                        <button wire:click="$set('confirmingDelete', false)" class="text-gray-400 hover:text-gray-600 rounded-full p-1">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="p-4 md:p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 flex items-center justify-center w-10 h-10 md:w-12 md:h-12 rounded-full bg-red-100 text-red-600">
                                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            </div>
                            <div class="ml-3 md:ml-4">
                                <h4 class="text-base md:text-lg font-medium text-gray-900">Hapus Santri</h4>
                                <p class="text-gray-500 mt-1 text-sm md:text-base">Apakah Anda yakin ingin menghapus santri ini?</p>
                            </div>
                        </div>
                    </div>
                    <div class="px-4 py-3 md:px-6 md:py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-2 md:space-x-3">
                        <button wire:click="$set('confirmingDelete', false)" 
                                class="px-3 py-1.5 md:px-4 md:py-2 bg-gray-500 hover:bg-gray-600 text-white text-xs md:text-sm font-medium rounded transition-colors duration-200">
                            Batal
                        </button>
                        <button wire:click="delete" 
                                class="px-3 py-1.5 md:px-4 md:py-2 bg-red-600 hover:bg-red-700 text-white text-xs md:text-sm font-medium rounded transition-colors duration-200 inline-flex items-center">
                            <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Hapus
                        </button>
                    </div>
                </div>
            </div>
        @endif

        {{-- ================= EDIT SANTRI MODAL ================= --}}
        @if($isEditing)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-lg md:rounded-xl shadow-xl w-full max-w-md">
                    <div class="px-4 py-3 md:px-6 md:py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                        <h3 class="text-base md:text-lg font-semibold text-gray-800">Edit Santri</h3>
                        <button wire:click="cancelEdit" class="text-gray-400 hover:text-gray-600 rounded-full p-1">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <form wire:submit.prevent="update" class="p-4 md:p-6 space-y-4">
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Nama</label>
                            <input type="text" wire:model.defer="editNama" 
                                   class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                            @error('editNama') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">NISN</label>
                            <input type="text" wire:model.defer="editNisn" 
                                   class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                            @error('editNisn') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Gender</label>
                            <select wire:model.defer="editGender" 
                                    class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Pilih Gender</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                            @error('editGender') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex justify-end space-x-2 md:space-x-3 pt-4">
                            <button type="button" wire:click="cancelEdit" 
                                    class="px-3 py-1.5 md:px-4 md:py-2 bg-gray-500 hover:bg-gray-600 text-white text-xs md:text-sm font-medium rounded transition-colors duration-200">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="px-3 py-1.5 md:px-4 md:py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs md:text-sm font-medium rounded transition-colors duration-200 inline-flex items-center">
                                <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Simpan
                            </button>
                        </div>
                    </form>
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
    </div>
</main>