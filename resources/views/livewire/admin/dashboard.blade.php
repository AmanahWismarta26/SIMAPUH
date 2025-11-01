<main class="main-content flex-1 p-6 lg:p-8 bg-gray-50 min-h-screen">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
        <div>
            <h1 class="text-xl lg:text-2xl font-bold text-gray-800">Dashboard Statistik</h1>
            <p class="text-gray-600 mt-1 text-sm lg:text-base">Ringkasan data dan aktivitas sistem</p>
        </div>
        <div class="text-gray-500 text-sm md:text-base">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    @php
        $cards = [
            ['title' => 'Jumlah Santri',          'value' => $jumlahSantri ?? 0,         'color' => 'bg-green-500',  'icon' => '👥'],
            ['title' => 'Jumlah Kelas',           'value' => $jumlahKelas ?? 0,          'color' => 'bg-yellow-500', 'icon' => '🏫'],
            ['title' => 'Jumlah Mapel',           'value' => $jumlahMapel ?? 0,          'color' => 'bg-blue-500',   'icon' => '📚'],
            ['title' => 'Jumlah Penguji',         'value' => $jumlahPenguji ?? 0,        'color' => 'bg-purple-500', 'icon' => '🧑‍🏫'],
            ['title' => 'Nilai Terkunci',         'value' => $jumlahTerkunci ?? 0,       'color' => 'bg-red-500',    'icon' => '🔒'],
            ['title' => 'Nilai Belum Terkunci',   'value' => $jumlahBelumTerkunci ?? 0,  'color' => 'bg-indigo-500', 'icon' => '🔓'],
        ];
    @endphp

    {{-- Grid kartu statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-10">
        @foreach($cards as $card)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 transition-all duration-200 hover:shadow-md">
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-12 h-12 rounded-lg {{ $card['color'] }} text-white text-xl">
                        {{ $card['icon'] }}
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-500">{{ $card['title'] }}</h3>
                        <p class="text-2xl font-bold text-gray-800">{{ $card['value'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Periode Aktif --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-800 flex items-center">
                <span class="mr-2">📅</span> Periode Aktif
            </h3>
        </div>
        <div class="p-6">
            @if($periodeAktif)
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-blue-100 text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Periode Aktif Saat Ini</p>
                        <p class="text-lg lg:text-xl font-bold text-gray-800">
                            {{ $periodeAktif->nama }} ({{ $periodeAktif->tahun }})
                        </p>
                    </div>
                </div>
            @else
                <div class="text-center py-8">
                    <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="mt-4 text-gray-500 font-medium">Belum ada periode aktif</p>
                </div>
            @endif
        </div>
    </div>
</main>
