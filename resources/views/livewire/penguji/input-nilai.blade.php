<div class="p-6 bg-gray-50 min-h-screen custom-scrollbar">
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Input Nilai Santri</h2>
                <p class="text-gray-600 mt-1">Input nilai untuk mata pelajaran dan kelas yang dipilih</p>
            </div>
            
            <!-- Debug Toggle Button (Development Only) -->
            @if(config('app.debug'))
                <!-- <button wire:click="toggleDebug" 
                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm">
                    🐛 {{ $showDebug ? 'Hide' : 'Show' }} Debug
                </button> -->
            @endif
        </div>
    </div>

    <!-- Debug Info Panel -->
    @if($showDebug && config('app.debug'))
        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 mb-6">
            <h4 class="font-bold text-purple-900 mb-2">🔍 Debug Information</h4>
            <div class="text-xs space-y-1 text-purple-800">
                <p><strong>Mapel ID:</strong> {{ $debugInfo['mapel_id'] ?? 'N/A' }}</p>
                <p><strong>Kelas ID:</strong> {{ $debugInfo['kelas_id'] ?? 'N/A' }}</p>
                <p><strong>Nama Kelas:</strong> {{ $debugInfo['nama_kelas'] ?? 'N/A' }}</p>
                <p><strong>Periode ID:</strong> {{ $debugInfo['periode_id'] ?? 'N/A' }}</p>
                <p><strong>Aspek Ditemukan:</strong> {{ $debugInfo['aspek_found'] ?? $debugInfo['aspek_count'] ?? 0 }}</p>
                
                @if(!empty($debugInfo['aspek_list']))
                    <p class="mt-2"><strong>List Aspek yang Ditemukan:</strong></p>
                    <ul class="ml-4 list-disc">
                        @foreach($debugInfo['aspek_list'] as $aspek)
                            <li>
                                {{ is_array($aspek) ? ($aspek['nama'] ?? 'N/A') : $aspek }} 
                                (ID: {{ is_array($aspek) ? ($aspek['id'] ?? 'N/A') : 'N/A' }}, 
                                Kelas: {{ is_array($aspek) ? ($aspek['kelas'] ?? 'NULL') : 'N/A' }})
                            </li>
                        @endforeach
                    </ul>
                @endif
                
                @if(!empty($debugInfo['query_conditions']))
                    <p class="mt-2"><strong>Query Search Conditions:</strong></p>
                    <ul class="ml-4 list-disc text-purple-700">
                        <li>Nama Kelas: <code class="bg-purple-100 px-1 rounded">{{ $debugInfo['query_conditions']['nama_kelas_searched'] ?? 'N/A' }}</code></li>
                        <li>Kelas ID: <code class="bg-purple-100 px-1 rounded">{{ $debugInfo['query_conditions']['kelas_id_searched'] ?? 'N/A' }}</code></li>
                    </ul>
                @endif
                
                @if(!empty($debugInfo['all_aspeks_in_db']))
                    <p class="mt-2"><strong>Semua Aspek di Database untuk Mapel Ini:</strong></p>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs border mt-1">
                            <thead>
                                <tr class="bg-purple-100">
                                    <th class="border p-1">ID</th>
                                    <th class="border p-1">Nama Aspek</th>
                                    <th class="border p-1">Kelas</th>
                                    <th class="border p-1">Periode ID</th>
                                    <th class="border p-1">Tipe</th>
                                    <th class="border p-1">Skala Max</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($debugInfo['all_aspeks_in_db'] as $aspek)
                                    <tr>
                                        <td class="border p-1 text-center">{{ $aspek['id'] ?? 'N/A' }}</td>
                                        <td class="border p-1">{{ $aspek['nama_aspek'] ?? 'N/A' }}</td>
                                        <td class="border p-1 text-center">
                                            <code class="bg-yellow-100 px-1 rounded">{{ $aspek['kelas'] ?? 'NULL' }}</code>
                                        </td>
                                        <td class="border p-1 text-center">{{ $aspek['periode_id'] ?? 'NULL' }}</td>
                                        <td class="border p-1 text-center">
                                            <span class="px-1 rounded text-xs {{ ($aspek['tipe'] ?? '') === 'benefit' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $aspek['tipe'] ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="border p-1 text-center">{{ $aspek['skala_max'] ?? 'NULL' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if ($isLocked)
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6 border border-red-200">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                <span>Nilai sudah dikunci. Tidak dapat diedit.</span>
            </div>
        </div>
    @endif

    @if ($pengujiDelegasiId)
        <div class="bg-yellow-100 text-yellow-800 p-4 rounded-lg mb-6 border border-yellow-200">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
                <span>
                    Anda login sebagai <strong>Delegasi</strong> dari:
                    <strong>{{ \App\Models\User::find($pengujiUtamaId)?->name }}</strong>
                </span>
            </div>
        </div>
    @endif

    <!-- Warning jika tidak ada aspek -->
    @if($aspeks->isEmpty())
        <div class="bg-orange-50 border border-orange-200 rounded-lg p-6 mb-6">
            <div class="flex items-start">
                <svg class="w-6 h-6 text-orange-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <h4 class="text-lg font-bold text-orange-900 mb-2">Aspek Penilaian Belum Tersedia</h4>
                    <p class="text-orange-800 mb-3">
                        Belum ada aspek penilaian yang dikonfigurasi untuk mata pelajaran dan kelas ini.
                    </p>
                    <div class="bg-white border border-orange-200 rounded p-3 text-sm text-gray-700">
                        <p class="font-semibold mb-1">Langkah yang perlu dilakukan:</p>
                        <ol class="list-decimal ml-5 space-y-1">
                            <li>Hubungi administrator sistem</li>
                            <li>Minta admin menambahkan aspek penilaian di menu <strong>Master Data → Aspek Penilaian</strong></li>
                            <li>Pastikan aspek penilaian dikaitkan dengan:
                                <ul class="list-disc ml-5 mt-1">
                                    <li>Mata Pelajaran yang benar</li>
                                    <li>Kelas yang sesuai (atau kosongkan untuk semua kelas)</li>
                                    <li>Periode aktif saat ini</li>
                                </ul>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-800">
                    Form Input Nilai
                    <span class="text-sm text-gray-500 font-normal ml-2">
                        ({{ $aspeks->count() }} Aspek Penilaian)
                    </span>
                </h3>
            </div>
            
            <form wire:submit.prevent="simpan" class="p-6">
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <th class="px-6 py-3 sticky left-0 bg-gray-100 z-10">No</th>
                                <th class="px-6 py-3 sticky left-12 bg-gray-100 z-10">Nama Santri</th>
                                @foreach($aspeks as $aspek)
                                    <th class="px-6 py-3 min-w-[120px]">
                                        <div class="flex flex-col">
                                            <span>{{ $aspek->nama_aspek }}</span>
                                            <span class="text-xs text-gray-400 font-normal mt-1">
                                                @if($aspek->tipe === 'cost')
                                                    Min: 0 (semakin rendah semakin baik)
                                                @else
                                                    Max: {{ $aspek->skala_max ?? '∞' }}
                                                @endif
                                            </span>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($santriList as $index => $santri)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap sticky left-0 bg-white">
                                        <div class="text-sm font-medium text-gray-900">{{ $index + 1 }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap sticky left-12 bg-white">
                                        <div class="text-sm font-medium text-gray-900">{{ $santri->nama }}</div>
                                    </td>
                                    @foreach($aspeks as $aspek)
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <input type="number"
                                                   step="any"
                                                   min="0"
                                                   @if($aspek->skala_max) max="{{ $aspek->skala_max }}" @endif
                                                   placeholder="0"
                                                   class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm {{ $isLocked ? 'bg-gray-100' : '' }}"
                                                   wire:model.lazy="nilai.{{ $santri->id }}.{{ $aspek->id }}"
                                                   @if($isLocked) disabled @endif>
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $aspeks->count() + 2 }}" class="px-6 py-8 text-center text-gray-500">
                                        <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        <p class="font-medium">Tidak ada santri di kelas ini</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($santriList->isNotEmpty())
                    <div class="mt-6 flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                            Kosongkan input jika santri tidak mengikuti ujian
                        </div>
                        
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-medium transition-colors duration-200 flex items-center {{ $isLocked ? 'bg-gray-400 hover:bg-gray-400 cursor-not-allowed' : '' }}"
                                @if($isLocked) disabled @endif>
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Simpan Nilai
                        </button>
                    </div>
                @endif
            </form>
        </div>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('notify', (event) => {
            const data = event[0] || event;
            Swal.fire({
                icon: data.type,
                text: data.message,
                timer: data.type === 'success' ? 2000 : 4000,
                showConfirmButton: data.type !== 'success'
            });
        });
    });
</script>
@endpush