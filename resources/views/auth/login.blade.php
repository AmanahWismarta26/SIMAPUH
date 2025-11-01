{{-- resources/views/auth/login.blade.php --}}
<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-br from-green-50 to-emerald-100 p-6">
        
        {{-- Logo --}}
        <div class="mb-6 p-4 rounded-full shadow-lg" style="background-color: #a18120ff;">
            <img src="{{ asset('images/logo-mh.png') }}" alt="Logo Mamba'ul Hikmah" class="w-28 h-auto">
        </div>

        {{-- Card Login --}}
        <div class="w-full max-w-md bg-white rounded-xl shadow-lg border border-yellow-600 p-6">
            
            {{-- Header --}}
            <h1 class="text-center text-2xl font-bold text-green-800 mb-2">SIMAPUH</h1>
<p class="text-center text-sm text-gray-600 mb-6">
    Sistem Informasi Penilaian Mapel Unggulan Mamba’ul Hikmah
</p>


            {{-- Error validation --}}
            <x-validation-errors class="mb-4" />

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Form Login --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-4">
                    <x-label for="email" value="{{ __('Email') }}" class="text-green-800 font-semibold"/>
                    <x-input id="email" 
                             class="block mt-1 w-full border-green-300 focus:border-green-500 focus:ring-green-500 rounded-lg" 
                             type="email" 
                             name="email" 
                             :value="old('email')" 
                             required 
                             autofocus 
                             autocomplete="username" />
                </div>
<div class="mb-4">
    <x-label for="password" value="{{ __('Password') }}" class="text-green-800 font-semibold"/>
    
    <div class="relative flex items-center">
        <x-input id="password" 
                 class="block w-full border-green-300 focus:border-green-500 focus:ring-green-500 rounded-lg pr-10 py-2" 
                 type="password" 
                 name="password" 
                 required 
                 autocomplete="current-password" />
        
        <button type="button" 
                class="absolute right-3 text-gray-500 flex items-center justify-center h-full" 
                onclick="togglePasswordVisibility()">
            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
        </button>
    </div>
</div>

<script>
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a10.05 10.05 0 012.875-4.825M6.01 6.01l12.02 12.02M15 12a3 3 0 11-6 0 3 3 0 016 0z" />`;
    } else {
        passwordInput.type = 'password';
        eyeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />`;
    }
}
</script>


                {{-- Remember me --}}
                <div class="flex items-center mb-4">
                    <x-checkbox id="remember_me" name="remember" class="text-green-600 border-green-400 focus:ring-green-500" />
                    <span class="ms-2 text-sm text-gray-700">{{ __('Ingat saya') }}</span>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-between">
                    @if (Route::has('password.request'))
                        <a class="underline text-sm text-yellow-700 hover:text-yellow-800" 
                           href="{{ route('password.request') }}">
                            {{ __('Lupa password?') }}
                        </a>
                    @endif

                    <x-button class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded-lg">
                        {{ __('Masuk') }}
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
