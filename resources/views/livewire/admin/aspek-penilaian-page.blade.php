<main class="main-content flex-1 p-3 md:p-4 lg:p-5 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto bg-gray-50">
        {{-- ================= HEADER ================= --}}
        <div class="mb-3 md:mb-4">
            <h1 class="text-xl md:text-2xl font-bold text-gray-800 flex items-center">
                <svg class="w-5 h-5 md:w-6 md:h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                Aspek Penilaian untuk {{ $mapel->nama }} - Kelas {{ $kelas }}
            </h1>
            <p class="text-sm md:text-base text-gray-600 mt-1">Kelola aspek penilaian untuk mata pelajaran ini</p>
        </div>

        {{-- ================= FORM SECTION ================= --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 md:p-4 mb-3 md:mb-4">
            <div class="border-b border-gray-200 pb-3 md:pb-4 mb-4 md:mb-6">
                <h2 class="text-base md:text-lg font-medium text-gray-800">
                    {{ $aspek_id ? 'Edit Aspek Penilaian' : 'Tambah Aspek Penilaian Baru' }}
                </h2>
            </div>

          <form wire:submit.prevent="simpan" class="space-y-4 md:space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
        {{-- Nama Aspek --}}
        <div>
            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">
                Nama Aspek <span class="text-red-500">*</span>
            </label>
            <input wire:model.defer="nama_aspek" type="text"
                class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="Masukkan nama aspek penilaian" />
            @error('nama_aspek') 
                <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
            @enderror
        </div>

        {{-- Bobot --}}
        <div>
            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">
                Bobot <span class="text-red-500">*</span>
            </label>
            <input wire:model.defer="bobot" type="number" step="0.01" min="0" max="1"
                class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="0.00 - 1.00" />
            @error('bobot') 
                <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
            @enderror
            <p class="text-xs text-gray-500 mt-1">Contoh: 0.30 untuk bobot 30%</p>
        </div>

        {{-- Tipe --}}
        <div>
            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">
                Tipe Kriteria <span class="text-red-500">*</span>
            </label>
            <select wire:model.defer="tipe"
                class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="benefit">Benefit (Semakin tinggi semakin baik)</option>
                <option value="cost">Cost (Semakin rendah semakin baik)</option>
            </select>
            @error('tipe') 
                <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
            @enderror
        </div>

        {{-- Skala Max --}}
        <div>
            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">
                Skala Maksimal
            </label>
            <input wire:model.defer="skala_max" type="number" min="1"
                class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="Contoh: 100" />
            @error('skala_max') 
                <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
            @enderror
            <p class="text-xs text-gray-500 mt-1">Nilai maksimal yang bisa dicapai</p>
        </div>

        {{-- Periode --}}
        <div class="md:col-span-2">
            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1">Periode (Opsional)</label>
            <select wire:model.defer="periode_id"
                class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">Semua Periode</option>
                @foreach ($periodes as $periode)
                    <option value="{{ $periode->id }}">{{ $periode->nama }} - {{ $periode->tahun }}</option>
                @endforeach
            </select>
            @error('periode_id') 
                <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
            @enderror
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3 pt-3 md:pt-4">
        <button type="submit"
            class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm md:text-base font-medium rounded-lg transition-colors duration-200">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            {{ $aspek_id ? 'Update' : 'Tambah' }}
        </button>
        @if ($aspek_id)
            <button type="button" wire:click="resetForm"
                class="inline-flex items-center justify-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white text-sm md:text-base font-medium rounded-lg transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Batal
            </button>
        @endif
    </div>
</form>
        </div>

        {{-- ================= TABLE SECTION ================= --}}
        <div class="bg-white rounded-lg md:rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 md:px-6 md:py-4 border-b border-gray-200 bg-gray-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                <h2 class="text-base md:text-lg font-medium text-gray-800">Daftar Aspek Penilaian</h2>
                <div class="text-xs md:text-sm text-gray-600 bg-gray-100 px-2 py-1 md:px-3 md:py-1 rounded-full">
                    Total: {{ $aspeks->count() }} aspek
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
    <tr class="bg-gray-100 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
        <th class="px-4 py-2 md:px-6 md:py-3">Nama Aspek</th>
        <th class="px-4 py-2 md:px-6 md:py-3 text-center">Bobot</th>
        <th class="px-4 py-2 md:px-6 md:py-3 text-center">Tipe</th>
        <th class="px-4 py-2 md:px-6 md:py-3 text-center">Skala</th>
        <th class="px-4 py-2 md:px-6 md:py-3">Periode</th>
        <th class="px-4 py-2 md:px-6 md:py-3 text-center">Aksi</th>
    </tr>
</thead>
<tbody class="divide-y divide-gray-200">
    @forelse ($aspeks as $aspek)
        <tr class="hover:bg-gray-50 transition-colors duration-150">
            <td class="px-4 py-3 md:px-6 md:py-4">
                <div class="font-medium text-gray-900 text-sm md:text-base">{{ $aspek->nama_aspek }}</div>
            </td>
            <td class="px-4 py-3 md:px-6 md:py-4 text-center">
                <span class="font-semibold text-gray-700">{{ number_format($aspek->bobot, 2) }}</span>
            </td>
            <td class="px-4 py-3 md:px-6 md:py-4 text-center">
                <span class="px-2 py-1 rounded-full text-xs font-medium 
                    {{ $aspek->tipe === 'benefit' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ ucfirst($aspek->tipe ?? 'benefit') }}
                </span>
            </td>
            <td class="px-4 py-3 md:px-6 md:py-4 text-center">
                {{ $aspek->skala_max ?? '-' }}
            </td>
            <td class="px-4 py-3 md:px-6 md:py-4">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium 
                    {{ $aspek->periode ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ $aspek->periode?->nama ?? '-' }}
                </span>
            </td>
            <td class="px-4 py-3 md:px-6 md:py-4">
                <div class="flex flex-col sm:flex-row sm:justify-center sm:space-x-2 space-y-1 sm:space-y-0">
                    <button wire:click="edit({{ $aspek->id }})"
                        class="inline-flex items-center justify-center px-2 py-1.5 md:px-3 md:py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded transition-colors duration-200">
                        <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit
                    </button>
                    <button wire:click="delete({{ $aspek->id }})"
                        onclick="return confirm('Yakin ingin menghapus aspek ini?')"
                        class="inline-flex items-center justify-center px-2 py-1.5 md:px-3 md:py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded transition-colors duration-200">
                        <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Hapus
                    </button>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="px-4 py-8 md:px-6 md:py-12 text-center">
                <svg class="w-12 h-12 md:w-16 md:h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="mt-3 text-base md:text-lg font-medium text-gray-900">Belum ada aspek penilaian</h3>
                <p class="mt-1 text-xs md:text-sm text-gray-500">Mulai dengan menambahkan aspek penilaian baru</p>
            </td>
        </tr>
    @endforelse
</tbody>
                </table>
            </div>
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