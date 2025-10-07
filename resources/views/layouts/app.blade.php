<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BNSP Beasiswa')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    @vite('resources/css/app.css')
</head>
<body class="font-sans bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-50 text-gray-900 min-h-screen">

    <!-- Header with gradient -->
    <header class="bg-white shadow-sm border-b border-amber-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-xl">🎓</span>
                    </div>
                    <h1 class="text-xl font-bold text-gray-800">BNSP Beasiswa</h1>
                </div>

                <nav role="navigation" class="hidden md:flex space-x-1">
                    <a href="{{ route('beasiswa.create') }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('beasiswa.create') ? 'bg-amber-500 text-white shadow-md' : 'text-gray-600 hover:bg-amber-50 hover:text-amber-600' }}">
                        Tambah Beasiswa
                    </a>
                    <a href="{{ route('beasiswa.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('beasiswa.index') ? 'bg-amber-500 text-white shadow-md' : 'text-gray-600 hover:bg-amber-50 hover:text-amber-600' }}">
                        List Beasiswa
                    </a>
                    <a href="{{ route('index') }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('index') ? 'bg-amber-500 text-white shadow-md' : 'text-gray-600 hover:bg-amber-50 hover:text-amber-600' }}">
                        Daftar Beasiswa
                    </a>
                    <a href="{{ route('pendaftaran.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-all {{ request()->routeIs('pendaftaran.index') ? 'bg-amber-500 text-white shadow-md' : 'text-gray-600 hover:bg-amber-50 hover:text-amber-600' }}">
                        List Pendaftar
                    </a>
                </nav>

                <!-- Mobile menu button -->
                <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile menu -->
            <nav id="mobile-menu" class="hidden md:hidden pb-4 space-y-2">
                <a href="/" class="block px-4 py-2 rounded-lg text-sm font-medium {{ request()->is('/') ? 'bg-amber-500 text-white' : 'text-gray-600 hover:bg-amber-50' }}">
                    Daftar Beasiswa
                </a>
                <a href="/list" class="block px-4 py-2 rounded-lg text-sm font-medium {{ request()->is('list') ? 'bg-amber-500 text-white' : 'text-gray-600 hover:bg-amber-50' }}">
                    List Pendaftar
                </a>
            </nav>
        </div>
    </header>

    <!-- Success notification -->
    @if(session("success"))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 absolute">
            <div id="successMessage" class="bg-green-50 border-l-4 border-green-500 rounded-lg p-4 shadow-sm animate-fade-in">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <span class="text-green-500 text-xl mr-3">✓</span>
                        <p class="text-green-800 font-medium">{{ session("success") }}</p>
                    </div>
                    <button onclick="dismissSuccessMessage()"
                            class="text-green-600 hover:text-green-800 hover:bg-green-100 rounded-full p-1 transition-all duration-200"
                            aria-label="Close notification">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <main role="main" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield("content")
    </main>

    <!-- Footer -->
    <footer class="mt-auto bg-white border-t border-gray-200 py-6 bottom-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-600 text-sm">
            <p>&copy; {{ date('Y') }} BNSP Beasiswa. All rights reserved.</p>
        </div>
    </footer>

    @vite('resources/js/app.js')

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Dismiss success message with fade out animation
        function dismissSuccessMessage() {
            const messageElement = document.getElementById('successMessage');
            if (messageElement) {
                // Add fade out animation
                messageElement.style.transition = 'opacity 0.3s ease-out, transform 0.3s ease-out';
                messageElement.style.opacity = '0';
                messageElement.style.transform = 'translateY(-10px)';

                // Remove element after animation completes
                setTimeout(() => {
                    messageElement.parentElement.remove();
                }, 300);
            }
        }

        // Auto-dismiss success message after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const successMessage = document.getElementById('successMessage');
            if (successMessage) {
                setTimeout(() => {
                    dismissSuccessMessage();
                }, 5000);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
