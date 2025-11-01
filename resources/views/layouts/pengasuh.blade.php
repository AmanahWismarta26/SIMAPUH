<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title ?? 'Pengasuh - SPK Santri' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        select, select option {
            color: #000000 !important;
            background-color: #ffffff !important;
            -webkit-text-fill-color: #000000!important;
        }
    </style>
    @livewireStyles
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gradient-to-br from-green-50 to-green-100 text-green-900 font-sans antialiased min-h-screen">

    <div class="flex min-h-screen">
        {{-- Sidebar khusus pengasuh --}}
        @include('layouts.partials.sidebar-pengasuh')

        {{-- Konten --}}
        <main class="flex-1 p-6 overflow-auto">
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-800 px-4 py-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-800 px-4 py-2 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    @livewireScripts
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('notify', (payload) => {
                const data = Array.isArray(payload) ? payload[0] : payload;
                Swal.fire({
                    icon: data.type,
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        });
    </script>
</body>
</html>
