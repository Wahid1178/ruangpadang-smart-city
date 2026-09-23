<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RuangPadang') | RuangPadang</title>

    {{-- Google Fonts sesuai DESIGN.md --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Material Symbols (dipakai di sidebar, topbar, dan hampir semua icon halaman) --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-surface font-inter text-on-surface antialiased">

    {{-- Sidebar berbeda tergantung area: admin.* atau mitra.* --}}
    @include(str_starts_with(Route::currentRouteName(), 'admin.') ? 'partials.sidebar-admin' : 'partials.sidebar-mitra')

    <div class="lg:pl-64">
        @include('partials.topbar')

        <main class="min-h-screen">
            <div class="p-4 lg:p-8 max-w-[1560px] mx-auto">

                {{-- Flash messages global, berlaku untuk semua halaman --}}
                @if (session('success'))
                    <div class="mb-6 flex items-center gap-2 px-4 py-3 rounded-lg bg-[#F0FDF4] border border-[#DCFCE7] text-[#15803D] text-sm font-medium">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 flex items-center gap-2 px-4 py-3 rounded-lg bg-[#FEF2F2] border border-[#FEE2E2] text-[#B91C1C] text-sm font-medium">
                        <span class="material-symbols-outlined text-[18px]">error</span>
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('info'))
                    <div class="mb-6 flex items-center gap-2 px-4 py-3 rounded-lg bg-[#F0F9FF] border border-[#BAE6FD] text-[#0284C7] text-sm font-medium">
                        <span class="material-symbols-outlined text-[18px]">info</span>
                        {{ session('info') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 px-4 py-3 rounded-lg bg-[#FEF2F2] border border-[#FEE2E2] text-[#B91C1C] text-sm">
                        <p class="font-semibold mb-1">Terjadi kesalahan pada input:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')

            </div>
        </main>
    </div>

    @vite('resources/js/app.js')
    @stack('scripts')
</body>
</html>
