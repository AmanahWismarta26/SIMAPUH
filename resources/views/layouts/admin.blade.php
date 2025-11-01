<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    
    <style>
        /* ===================================
           CUSTOM SCROLLBAR - MODERN & ESTETIK
           =================================== */
        
        /* Webkit Browsers (Chrome, Safari, Edge) */
        .custom-scrollbar::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f8fafc;
            border-radius: 12px;
            margin: 4px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #e2e8f0 0%, #cbd5e1 100%);
            border-radius: 12px;
            border: 2px solid #f8fafc;
            transition: all 0.3s ease;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #cbd5e1 0%, #94a3b8 100%);
            border-color: #f1f5f9;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:active {
            background: linear-gradient(180deg, #94a3b8 0%, #64748b 100%);
        }
        
        /* Firefox */
        .custom-scrollbar {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f8fafc;
        }
        
        /* ===================================
           THIN SCROLLBAR VARIANT
           =================================== */
        
        .thin-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        
        .thin-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .thin-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
            transition: background 0.2s ease;
        }
        
        .thin-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        .thin-scrollbar {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        
        /* ===================================
           DARK MODE SCROLLBAR
           =================================== */
        
        @media (prefers-color-scheme: dark) {
            .custom-scrollbar::-webkit-scrollbar-track {
                background: #1e293b;
            }
            
            .custom-scrollbar::-webkit-scrollbar-thumb {
                background: linear-gradient(180deg, #334155 0%, #475569 100%);
                border-color: #1e293b;
            }
            
            .custom-scrollbar::-webkit-scrollbar-thumb:hover {
                background: linear-gradient(180deg, #475569 0%, #64748b 100%);
            }
            
            .custom-scrollbar {
                scrollbar-color: #475569 #1e293b;
            }
        }
        
        /* ===================================
           RESPONSIVE SCROLLBAR
           =================================== */
        
        @media (max-width: 1024px) {
            .custom-scrollbar::-webkit-scrollbar {
                width: 8px;
                height: 8px;
            }
        }
        
        @media (max-width: 768px) {
            .custom-scrollbar::-webkit-scrollbar {
                width: 5px;
                height: 5px;
            }
            
            .custom-scrollbar::-webkit-scrollbar-thumb {
                border-width: 1px;
            }
        }
        
        @media (max-width: 640px) {
            .custom-scrollbar::-webkit-scrollbar {
                width: 4px;
                height: 4px;
            }
            
            .custom-scrollbar::-webkit-scrollbar-track {
                margin: 2px;
            }
        }
        
        /* ===================================
           SMOOTH SCROLLING
           =================================== */
        
        html {
            scroll-behavior: smooth;
        }
        
        .custom-scrollbar {
            scroll-behavior: smooth;
        }
        
        /* ===================================
           HIDE SCROLLBAR (Optional)
           =================================== */
        
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        /* ===================================
           LAYOUT UTILITIES
           =================================== */
        
        .main-container {
            height: 100vh;
            overflow: hidden;
            display: flex;
        }
        
        .content-area {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            position: relative;
        }
        
        /* Fade effect pada scroll */
        .scroll-fade::before {
            content: '';
            position: sticky;
            top: 0;
            left: 0;
            right: 0;
            height: 20px;
            background: linear-gradient(180deg, white 0%, transparent 100%);
            z-index: 10;
            pointer-events: none;
        }
        
        .scroll-fade::after {
            content: '';
            position: sticky;
            bottom: 0;
            left: 0;
            right: 0;
            height: 20px;
            background: linear-gradient(0deg, white 0%, transparent 100%);
            z-index: 10;
            pointer-events: none;
        }
        
        /* ===================================
           ANIMATION
           =================================== */
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }
        
        /* Mobile specific adjustments */
        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }
            
            .content-area {
                height: 100%;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="main-container">
        {{-- Sidebar khusus admin --}}
        <aside class="custom-scrollbar">
            @include('layouts.partials.sidebar')
        </aside>
        
        {{-- Konten Area dengan Custom Scrollbar --}}
        <main class="content-area custom-scrollbar">
            <div class="container mx-auto px-4 py-6 lg:px-8">
                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="mb-4 rounded-lg bg-green-50 p-4 text-green-800 shadow-sm animate-fade-in">
                        <div class="flex items-center">
                            <svg class="mr-2 h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif
                
                @if (session('error'))
                    <div class="mb-4 rounded-lg bg-red-50 p-4 text-red-800 shadow-sm animate-fade-in">
                        <div class="flex items-center">
                            <svg class="mr-2 h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                @endif
                
                {{-- Main Content Slot --}}
                {{ $slot }}
            </div>
        </main>
    </div>
    
    @livewireScripts
</body>
</html>