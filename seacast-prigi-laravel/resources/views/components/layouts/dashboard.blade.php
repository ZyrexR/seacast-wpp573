@props([
    'title' => 'SEACAST — Ruang Kendali Operasional Kelautan',
    'fullBleed' => false,
    'withMap' => false
])
<!DOCTYPE html>
<html lang="id" data-theme="dashboard" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'SEACAST — Ruang Kendali Operasional Kelautan' }}</title>

    <!-- Favicon & Brand Icons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/branding/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/branding/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/branding/apple-touch-icon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900|jetbrains-mono:400,600,700&display=swap" rel="stylesheet" />

    <script>
        (function () {
            try {
                if (localStorage.getItem('seacast_contrast') === 'sunlight') {
                    document.documentElement.setAttribute('data-contrast', 'sunlight');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Compiled Assets (includes bundled Leaflet) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')
</head>
<body class="bg-[var(--theme-bg,#071B2B)] text-[var(--theme-text,#EEF5F9)] min-h-screen flex antialiased font-sans">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[2000] focus:px-4 focus:py-2 focus:rounded-xl focus:bg-cyan-400 focus:text-slate-950 focus:font-bold">
        Lompat ke konten utama
    </a>

    <!-- Dashboard Sidebar -->
    <x-dashboard.sidebar />

    <!-- Main Operational Workspace -->
    <div class="flex-1 min-w-0 lg:pl-64 flex flex-col min-h-screen">
        <!-- Topbar -->
        <x-dashboard.topbar :title="$title ?? 'Operational Deck'" />

        <!-- Network Offline Indicator -->
        <div
            x-data="{ offline: !navigator.onLine }"
            x-init="window.addEventListener('offline', () => offline = true); window.addEventListener('online', () => offline = false);"
            x-show="offline"
            x-cloak
            role="status"
            class="bg-amber-500/20 border-b border-amber-400/50 text-amber-200 px-4 py-2 text-xs font-medium flex items-center justify-center gap-2"
        >
            <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
            <span>Koneksi internet terputus. Data baru tidak dapat dimuat hingga sinyal kembali.</span>
        </div>

        <!-- Subheader / Notification Flash -->
        @if(session('success'))
            <div class="px-4 sm:px-6 lg:px-8 mt-4">
                <x-ui.alert variant="success" :dismissible="true">
                    {{ session('success') }}
                </x-ui.alert>
            </div>
        @endif
        @if(session('error'))
            <div class="px-4 sm:px-6 lg:px-8 mt-4">
                <x-ui.alert variant="danger" :dismissible="true">
                    {{ session('error') }}
                </x-ui.alert>
            </div>
        @endif

        <!-- Main Body -->
        <main id="main-content" class="flex-1 {{ $fullBleed ? 'p-0 overflow-hidden flex flex-col' : 'p-4 sm:p-6 lg:p-8 space-y-6' }}">
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
