<main class="main-content flex-1 p-3 md:p-4 lg:p-5 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto bg-gray-50">
        {{-- ================= NOTIFICATION ================= --}}
        @if (session()->has('success'))
            <div class="mb-4 md:mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-md shadow-md relative" 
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
                        <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-700">
                            {{ session('success') }}
                        </p>
                    </div>
                    <div class="ml-auto pl-3">
                        <div class="-mx-1.5 -my-1.5">
                            <button @click="show = false" class="inline-flex bg-green-50 rounded-md p-1.5 text-green-500 hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-green-50 focus:ring-green-600">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (session()->has('error'))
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
                        <p class="text-sm font-medium text-red-700">
                            {{ session('error') }}
                        </p>
                    </div>
                    <div class="ml-auto pl-3">
                        <div class="-mx-1.5 -my-1.5">
                            <button @click="show = false" class="inline-flex bg-red-50 rounded-md p-1.5 text-red-500 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-red-50 focus:ring-red-600">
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
        <svg class="w-5 h-5 md:w-6 md:h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
        </svg>
        Assignment Penguji
    </h1>
    <p class="text-sm md:text-base text-gray-600 mt-1">
        Assign penguji ke mata pelajaran dan kelas. 
        <span class="text-blue-600 font-medium">
            Satu penguji dapat di-assign ke multiple mapel/kelas.
        </span>
    </p>
</div>

        {{-- ================= FORM SECTION ================= --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 md:p-4 mb-3 md:mb-4">
            <div class="border-b border-gray-200 pb-3 md:pb-4 mb-4 md:mb-6">
                <h2 class="text-base md:text-lg font-medium text-gray-800">
                    {{ $edit_id ? 'Edit' : 'Tambah' }} Assignment Penguji
                </h2>
                <p class="text-xs md:text-sm text-gray-600 mt-1">Assign penguji ke mata pelajaran, kelas, dan periode</p>
            </div>

            {{-- Info Box: Link ke Kelola Penguji --}}
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 md:p-4 mb-4 md:mb-6">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-blue-800">Penguji belum terdaftar?</p>
                        <p class="text-xs text-blue-700 mt-1">
                            Silakan buat akun penguji baru terlebih dahulu di menu 
                            <a href="{{ route('admin.kelola-penguji') }}" class="underline font-semibold hover:text-blue-900 inline-flex items-center">
                                Kelola Akun Penguji
                                <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Form Assignment --}}
            <div class="space-y-4 md:space-y-6">
                {{-- Autocomplete Search Penguji --}}
                <div class="relative">
                    <label for="user_search" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">
                        Pilih Penguji <span class="text-red-500">*</span>
                        @if($edit_id)
                            <span class="text-xs text-gray-500 ml-2">(Saat edit, penguji sudah terpilih)</span>
                        @endif
                    </label>
                    <div class="relative">
                        <input id="user_search" 
                               type="text" 
                               wire:model.live.debounce.300ms="user_name" 
                               placeholder="{{ $edit_id && $user_id ? 'Penguji: ' . $user_name : 'Ketik minimal 2 karakter untuk mencari penguji...' }}" 
                               autocomplete="off" 
                               class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-10 @if($user_id) bg-green-50 border-green-300 @endif"
                               aria-describedby="user_search_error"
                               aria-expanded="{{ !empty($searchResults) && strlen($user_name ?? '') >= 2 ? 'true' : 'false' }}"
                               aria-haspopup="listbox"
                               role="combobox" />
                        
                        {{-- User Selected Indicator --}}
                        @if($user_id)
                            <div class="absolute right-3 top-1/2 transform -translate-y-1/2">
                                <div class="flex items-center text-green-600">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                        @else
                            <div class="absolute right-3 top-1/2 transform -translate-y-1/2">
                                <svg class="h-4 w-4 md:h-5 md:w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- Autocomplete Results --}}
                    @if(!empty($searchResults) && strlen($user_name ?? '') >= 2 && !$user_id)
                        <ul class="absolute w-full mt-1 max-h-56 overflow-auto bg-white border border-gray-300 rounded-lg shadow-lg z-50"
                            role="listbox"
                            aria-label="Hasil pencarian penguji">
                            @foreach($searchResults as $user)
                                <li wire:click="selectUser({{ $user['id'] }}, '{{ addslashes($user['name']) }}')" 
                                    class="px-3 py-2 md:px-4 md:py-3 cursor-pointer hover:bg-blue-50 focus:bg-blue-50 focus:outline-none border-b border-gray-100 last:border-b-0 transition-colors duration-150"
                                    role="option"
                                    tabindex="0">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-7 w-7 md:h-8 md:w-8">
                                            <div class="h-7 w-7 md:h-8 md:w-8 rounded-full bg-blue-100 flex items-center justify-center">
                                                <span class="text-xs md:text-sm font-medium text-blue-600">
                                                    {{ strtoupper(substr($user['name'], 0, 1)) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-2 md:ml-3">
                                            <div class="text-sm md:text-base font-medium text-gray-900">{{ $user['name'] }}</div>
                                            <div class="text-xs md:text-sm text-gray-500">{{ $user['email'] }}</div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    {{-- No Results Found --}}
                    @if(!empty($user_name) && strlen($user_name) >= 2 && empty($searchResults) && !$user_id)
                        <div class="absolute w-full mt-1 p-3 md:p-4 bg-white border border-gray-300 rounded-lg shadow-lg z-50 text-center">
                            <svg class="w-6 h-6 md:w-8 md:h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-xs md:text-sm text-gray-500 font-medium">Penguji tidak ditemukan</p>
                            <p class="text-xs text-gray-400 mt-1">
                                <a href="{{ route('admin.kelola-penguji') }}" class="text-blue-600 hover:text-blue-800 underline">
                                    Buat akun penguji baru
                                </a>
                            </p>
                        </div>
                    @endif

                    @error('user_name') 
                        <p id="user_search_error" class="text-red-500 text-xs mt-1 flex items-center">
                            <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ $message }}
                        </p> 
                    @enderror
                </div>

                {{-- Dropdown Assignment --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 md:gap-4">
                    <div>
                        <label for="mapel_id" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">
                            Mata Pelajaran <span class="text-red-500">*</span>
                        </label>
                        <select id="mapel_id" 
                                wire:model="mapel_id" 
                                class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                aria-describedby="mapel_error">
                            <option value="">-- Pilih Mapel --</option>
                            @foreach($mapels as $m)
                                <option value="{{ $m->id }}">{{ $m->nama }}</option>
                            @endforeach
                        </select>
                        @error('mapel_id') 
                            <p id="mapel_error" class="text-red-500 text-xs mt-1 flex items-center">
                                <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </p> 
                        @enderror
                    </div>

                    <div>
                        <label for="kelas_id" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">
                            Kelas <span class="text-red-500">*</span>
                        </label>
                        <select id="kelas_id" 
                                wire:model="kelas_id" 
                                class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                aria-describedby="kelas_error">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($kelass as $kelas)
                                <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                            @endforeach
                        </select>
                        @error('kelas_id') 
                            <p id="kelas_error" class="text-red-500 text-xs mt-1 flex items-center">
                                <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </p> 
                        @enderror
                    </div>

                    <div>
                        <label for="periode_id" class="block text-xs md:text-sm font-medium text-gray-700 mb-1">
                            Periode <span class="text-red-500">*</span>
                        </label>
                        <select id="periode_id" 
                                wire:model="periode_id" 
                                class="w-full px-3 py-2 md:px-4 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                aria-describedby="periode_error">
                            <option value="">-- Pilih Periode --</option>
                            @foreach($periodes as $p)
                                <option value="{{ $p->id }}">{{ $p->nama }}</option>
                            @endforeach
                        </select>
                        @error('periode_id') 
                            <p id="periode_error" class="text-red-500 text-xs mt-1 flex items-center">
                                <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </p> 
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3 pt-4 md:pt-6 border-t border-gray-200 mt-4 md:mt-6">
                @if($edit_id)
                    <button wire:click="cancelEdit" 
                            type="button" 
                            class="inline-flex items-center justify-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white text-sm md:text-base font-medium rounded-lg transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Batal
                    </button>
                @else
                    <button wire:click="resetForm" 
                            type="button" 
                            class="inline-flex items-center justify-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white text-sm md:text-base font-medium rounded-lg transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Reset
                    </button>
                @endif
                <button wire:click="simpan" 
                        type="button" 
                        class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm md:text-base font-medium rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $edit_id ? 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z' : 'M5 13l4 4L19 7' }}"></path>
                    </svg>
                    {{ $edit_id ? 'Update Assignment' : 'Simpan Assignment' }}
                </button>
            </div>
        </div>

        {{-- ================= TABLE SECTION ================= --}}
        <div class="bg-white rounded-lg md:rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 md:px-6 md:py-4 border-b border-gray-200 bg-gray-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                <h2 class="text-base md:text-lg font-medium text-gray-800">Daftar Assignment Penguji</h2>
                <div class="text-xs md:text-sm text-gray-600 bg-gray-100 px-2 py-1 md:px-3 md:py-1 rounded-full">
                    Total: {{ count($pengampu ?? []) }} assignment
                </div>
            </div>

            @if(count($pengampu ?? []) > 0)
                {{-- Search Bar --}}
                <div class="px-4 py-3 md:px-6 md:py-4 border-b border-gray-200">
                    <div class="relative max-w-md">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 md:h-5 md:w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="text" 
                               placeholder="Cari nama penguji, mapel, atau kelas..."
                               class="w-full pl-10 pr-4 py-2 md:py-2.5 text-sm md:text-base rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               wire:model.live.debounce.300ms="searchTerm">
                    </div>
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-2 md:px-6 md:py-3">No</th>
                            <th class="px-4 py-2 md:px-6 md:py-3">Penguji</th>
                            <th class="px-4 py-2 md:px-6 md:py-3">Mapel</th>
                            <th class="px-4 py-2 md:px-6 md:py-3">Kelas</th>
                            <th class="px-4 py-2 md:px-6 md:py-3 hidden lg:table-cell">Periode</th>
                            <th class="px-4 py-2 md:px-6 md:py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($pengampu as $i => $row)
                            <tr class="hover:bg-gray-50 transition-colors duration-150 @if($edit_id === $row->id) bg-blue-50 border-l-4 border-blue-500 @endif">
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    <span class="font-medium text-gray-600 text-sm md:text-base">{{ $i + 1 }}</span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-7 w-7 md:h-8 md:w-8">
                                            <div class="h-7 w-7 md:h-8 md:w-8 rounded-full bg-blue-100 flex items-center justify-center">
                                                <span class="text-xs md:text-sm font-medium text-blue-600">
                                                    {{ strtoupper(substr($row->user->name, 0, 1)) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-2 md:ml-3">
                                            <p class="font-medium text-gray-900 text-sm md:text-base">{{ $row->user->name }}</p>
                                            <p class="text-xs text-gray-500 md:text-sm">{{ $row->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        {{ $row->mapel->nama }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                        {{ $row->kelas->nama_kelas }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4 hidden lg:table-cell">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                        {{ $row->periode->nama }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    <div class="flex flex-col sm:flex-row sm:justify-center sm:space-x-2 space-y-1 sm:space-y-0">
                                        <button wire:click="edit({{ $row->id }})" 
                                                class="inline-flex items-center justify-center px-2 py-1.5 md:px-3 md:py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded transition-colors duration-200">
                                            <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                            Edit
                                        </button>
                                        <button wire:click="confirmDelete({{ $row->id }})" 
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
                                <td colspan="6" class="px-4 py-8 md:px-6 md:py-12 text-center">
                                    <svg class="w-12 h-12 md:w-16 md:h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                    <h3 class="mt-3 text-base md:text-lg font-medium text-gray-900">Belum ada assignment penguji</h3>
                                    <p class="mt-1 text-xs md:text-sm text-gray-500">Tambahkan assignment penguji untuk memulai</p>
                                    <div class="mt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
                                        <a href="{{ route('admin.kelola-penguji') }}" 
                                           class="inline-flex items-center justify-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm md:text-base font-medium rounded-lg transition-colors duration-200">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                            </svg>
                                            Buat Akun Penguji
                                        </a>
                                        <button wire:click="resetForm" 
                                                class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm md:text-base font-medium rounded-lg transition-colors duration-200">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            Tambah Assignment
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if(method_exists($pengampu ?? collect(), 'hasPages') && $pengampu->hasPages())
                <div class="px-4 py-3 md:px-6 md:py-4 border-t border-gray-200 bg-gray-50">
                    {{ $pengampu->links() }}
                </div>
            @endif
        </div>

        {{-- ================= DELETE CONFIRMATION MODAL ================= --}}
        @if($showDeleteModal ?? false)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" 
             x-data="{ show: true }" 
             x-show="show"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="bg-white rounded-lg md:rounded-xl shadow-xl w-full max-w-md"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95">
                <div class="px-4 py-3 md:px-6 md:py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-base md:text-lg font-semibold text-gray-800">Konfirmasi Hapus</h3>
                    <button wire:click="$set('showDeleteModal', false)" class="text-gray-400 hover:text-gray-600 rounded-full p-1 hover:bg-gray-200 transition-colors duration-200">
                        <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="p-4 md:p-6">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 flex items-center justify-center w-10 h-10 md:w-12 md:h-12 rounded-full bg-red-100 text-red-600">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-3 md:ml-4 flex-1">
                            <h4 class="text-base md:text-lg font-medium text-gray-900">Hapus Assignment Penguji</h4>
                            <p class="text-xs md:text-sm text-gray-500 mt-2">Apakah Anda yakin ingin menghapus assignment ini? Tindakan ini tidak dapat dibatalkan.</p>
                        </div>
                    </div>
                </div>
                <div class="px-4 py-3 md:px-6 md:py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-2 md:space-x-3">
                    <button wire:click="$set('showDeleteModal', false)" 
                            class="px-3 py-1.5 md:px-4 md:py-2 bg-gray-500 hover:bg-gray-600 text-white text-sm md:text-base font-medium rounded-lg transition-colors duration-200">
                        Batal
                    </button>
                    <button wire:click="delete" 
                            class="px-3 py-1.5 md:px-4 md:py-2 bg-red-600 hover:bg-red-700 text-white text-sm md:text-base font-medium rounded-lg transition-colors duration-200 inline-flex items-center">
                        <svg class="w-4 h-4 mr-1 md:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
        @endif

        {{-- ================= LOADING SPINNER ================= --}}
        <div wire:loading class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg md:rounded-xl p-4 md:p-6 flex items-center shadow-xl">
                <div class="animate-spin rounded-full h-6 w-6 md:h-8 md:w-8 border-b-2 border-blue-600 mr-3"></div>
                <span class="text-sm md:text-base text-gray-700 font-medium">Memproses...</span>
            </div>
        </div>
    </div>
</main>