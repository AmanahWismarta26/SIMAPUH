<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-2xl font-bold mb-4">Selamat Datang di Dashboard Admin</h3>
                <p class="text-gray-600 mb-6">Sistem Manajemen Pengurus Pendidikan MH</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="bg-blue-500 hover:bg-blue-600 text-white p-4 rounded-lg text-center">
                        <h4 class="font-bold">Kelola Data</h4>
                        <p class="text-sm">Akses halaman admin</p>
                    </a>
                    
                    <a href="{{ route('profile.show') }}" 
                       class="bg-green-500 hover:bg-green-600 text-white p-4 rounded-lg text-center">
                        <h4 class="font-bold">Profile</h4>
                        <p class="text-sm">Update informasi akun</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>