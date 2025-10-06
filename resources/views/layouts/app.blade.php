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
  <body class="font-sans bg-gray-200 text-gray-900 min-h-screen flex flex-col">
    <nav role="navigation" class="max-w-screen-xl mx-auto p-4 bg-gray-50 mt-6 rounded-xl">
        <ul>
            <li class="font-semibold text-gray-700 underline hover:opacity-60">
                <a href="/">Daftar Beasiswa</a>
            </li>
        </ul>
    </nav>
    @if(session("success"))
        <div>
            Berhasil!
        </div>
    @endif
    <main role="main"
            class="flex-grow transition-all duration-300 relative w-full max-w-screen-xl mx-auto py-6">
        @yield("content")
    </main>

  <!-- Global Scripts -->
  @vite('resources/js/app.js')

  <!-- Scripts dari child -->
  @stack('scripts')
</body>
</html>
