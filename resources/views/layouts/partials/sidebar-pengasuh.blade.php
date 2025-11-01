<div class="w-64 min-h-screen bg-green-800 text-white p-6 shadow-lg flex flex-col fixed left-0 top-0 overflow-y-auto">
    <!-- Header -->
    <div class="flex items-center mb-8 space-x-3">
        <div class="bg-yellow-400 text-green-900 font-bold w-10 h-10 rounded-full flex items-center justify-center">
            🕌
        </div>
        <div>
            <h2 class="text-lg font-bold leading-tight">SIMAPUH</h2>
            <span class="text-xs text-green-200">Pengasuh Panel</span>
        </div>
    </div>

    <!-- Menu -->
    <ul class="space-y-5 flex-1">
        <li>
            <a href="{{ route('pengasuh.dashboard') }}"
               class="flex items-center px-3 py-2 rounded-md transition-all duration-200
               {{ request()->routeIs('pengasuh.dashboard') 
                    ? 'bg-green-600 border-l-4 border-yellow-400 font-bold' 
                    : 'hover:bg-green-700 hover:text-yellow-300' }}">
                📊 <span class="ml-3">Dashboard</span>
            </a>
        </li>

        <li>
            <a href="{{ route('pengasuh.rekap.index') }}"
               class="flex items-center px-3 py-2 rounded-md transition-all duration-200
               {{ request()->routeIs('pengasuh.rekap.index') 
                    ? 'bg-green-600 border-l-4 border-yellow-400 font-bold' 
                    : 'hover:bg-green-700 hover:text-yellow-300' }}">
                📑 <span class="ml-3">Rekap Nilai</span>
            </a>
        </li>
    </ul>

    <!-- Logout -->
    <form method="POST" action="{{ route('logout') }}" class="mt-6">
        @csrf
        <button type="submit"
            class="w-full flex items-center px-3 py-2 rounded-md bg-red-600 hover:bg-red-700 transition duration-200">
            🚪 <span class="ml-3">Logout</span>
        </button>
    </form>
</div>

<style>
.menu-link {
    @apply flex items-center px-3 py-2 rounded-md transition-all duration-200 hover:bg-green-700 hover:text-yellow-300;
}
.menu-link.active {
    @apply bg-green-600 border-l-4 border-yellow-400 font-bold;
}
</style>