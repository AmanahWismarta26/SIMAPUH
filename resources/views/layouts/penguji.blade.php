<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title ?? 'Penguji - Program Unggulan' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gradient-to-br from-green-50 to-green-100 text-green-900 font-sans antialiased min-h-screen">

    <!-- Navbar -->
    <nav class="bg-green-100 shadow-md p-4 flex justify-between items-center mb-6 rounded">
        <div class="flex items-center space-x-4">
            <a href="{{ route('penguji.input-nilai') }}" class="font-bold text-green-900 hover:text-green-700">Halaman Awal</a>
        </div>
        <div class="flex items-center space-x-4">
            <span class="text-green-900">Halo, {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition-colors">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Konten halaman -->
    <main class="p-6">
        {{ $slot }}
    </main>

    @livewireScripts
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('notify', (payload) => {
                const data = Array.isArray(payload) ? payload[0] : payload;
                Swal.fire({
                    icon: data.type,   // 'success' | 'error'
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        });
    </script>
</body>
</html>
