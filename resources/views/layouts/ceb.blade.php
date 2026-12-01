<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans antialiased text-sm">
    <header class="fixed top-0 z-50 w-full bg-[#025893] px-4 py-3 text-white shadow">
        <div class="mx-auto flex max-w-7xl items-center justify-between">
            <div class="text-xl font-semibold tracking-wide">C.E.B — Contractor Billing</div>
            @auth
                <div class="flex items-center gap-4 text-sm">
                    <span>{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded bg-white/15 px-3 py-1 hover:bg-white/25">Logout</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <main class="mx-auto min-h-screen max-w-7xl px-4 pb-20 pt-20">
        @if (session('success'))
            <div class="mb-4 rounded border border-green-300 bg-green-50 px-4 py-2 text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded border border-red-300 bg-red-50 px-4 py-2 text-red-800">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="fixed bottom-0 z-40 w-full bg-[#025893] px-4 py-2 text-center text-xs text-white">
        <p>&copy; {{ date('Y') }} All rights reserved Saranga Ranaweera</p>
        <p class="mt-0.5">
            <a href="https://wa.me/94712440250" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-1.5 text-white underline-offset-2 hover:underline">
                WhatsApp: 0712440250
            </a>
        </p>
    </footer>
    @stack('scripts')
</body>
</html>