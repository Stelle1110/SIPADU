<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @hasSection('title')
            @yield('title') &mdash; SIPADU
        @else
            SIPADU &mdash; Sistem Informasi Penerimaan Peserta Didik Baru
        @endif
    </title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style type="text/tailwindcss">
            @theme {
                --font-sans: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji',
                    'Segoe UI Symbol', 'Noto Color Emoji';
                --color-sipadu-navy: #0F2942;
                --color-sipadu-navy-dark: #0B2C59;
                --color-sipadu-blue: #0A58CA;
                --color-sipadu-blue-dark: #084298;
                --color-sipadu-surface: #F8FAFC;
            }
        </style>
    @endif

    @stack('styles')
</head>
<body class="@yield('body_class', 'min-h-screen flex flex-col bg-[#F8FAFC] text-[#0F2942] font-sans antialiased selection:bg-[#0A58CA] selection:text-white')">
    @hasSection('header')
        @yield('header')
    @endif

    <main class="@yield('main_class', 'flex-1')">
        @yield('content')
    </main>

    @hasSection('footer')
        @yield('footer')
    @endif

    @stack('scripts')
</body>
</html>
