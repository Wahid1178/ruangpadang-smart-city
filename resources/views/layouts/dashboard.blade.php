<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RuangPadang') | RuangPadang</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Material Symbols --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    {{-- Tailwind CSS CDN + Token Design System --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-secondary-container": "#715300",
                        "on-primary-fixed-variant": "#881c24",
                        "on-secondary": "#ffffff",
                        "primary-fixed": "#ffdad8",
                        "surface-container": "#eeeeeb",
                        "on-primary-fixed": "#410007",
                        "surface-container-highest": "#e2e3e0",
                        "tertiary-fixed": "#e1e2e6",
                        "secondary-fixed": "#ffdfa0",
                        "on-tertiary-container": "#b6b8bc",
                        "on-surface-variant": "#574140",
                        "tertiary-fixed-dim": "#c5c6ca",
                        "secondary-container": "#ffc641",
                        "tertiary-container": "#46494c",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary-fixed-variant": "#44474a",
                        "on-primary-container": "#ff9d9b",
                        "surface": "#f9f9f6",
                        "outline-variant": "#debfbe",
                        "inverse-on-surface": "#f1f1ee",
                        "error-container": "#ffdad6",
                        "on-background": "#1a1c1b",
                        "primary": "#6b0212",
                        "on-secondary-fixed": "#261a00",
                        "inverse-surface": "#2f312f",
                        "on-tertiary-fixed": "#191c1f",
                        "on-error-container": "#93000a",
                        "inverse-primary": "#ffb3b1",
                        "surface-bright": "#f9f9f6",
                        "secondary": "#795900",
                        "surface-dim": "#dadad7",
                        "tertiary": "#303336",
                        "primary-container": "#8b1e26",
                        "surface-container-high": "#e8e8e5",
                        "on-primary": "#ffffff",
                        "on-error": "#ffffff",
                        "background": "#f9f9f6",
                        "surface-variant": "#e2e3e0",
                        "outline": "#8b7170",
                        "on-surface": "#1a1c1b",
                        "primary-fixed-dim": "#ffb3b1",
                        "surface-container-low": "#f4f4f1",
                        "error": "#ba1a1a",
                        "on-tertiary": "#ffffff",
                        "secondary-fixed-dim": "#f6be39",
                        "on-secondary-fixed-variant": "#5c4300"
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                    spacing: {
                        "space-xl": "2.5rem",
                        "space-lg": "1.5rem",
                        "space-md": "1rem",
                        "gutter-mobile": "1rem",
                        "margin": "2rem",
                        "space-xs": "0.25rem",
                        "space-sm": "0.5rem",
                        "margin-mobile": "1rem",
                        "gutter": "1.5rem"
                    },
                    fontFamily: {
                        "label-md": ["Plus Jakarta Sans", "sans-serif"],
                        "body-sm": ["Inter", "sans-serif"],
                        "headline-xl": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-xl-mobile": ["Plus Jakarta Sans", "sans-serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "headline-lg-mobile": ["Plus Jakarta Sans", "sans-serif"],
                        "display-hero-mobile": ["Plus Jakarta Sans", "sans-serif"],
                        "body-lg": ["Inter", "sans-serif"],
                        "display-hero": ["Plus Jakarta Sans", "sans-serif"],
                        "title-md": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-md": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-sm": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "label-caps": ["Plus Jakarta Sans", "sans-serif"],
                        "label-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "jakarta": ["Plus Jakarta Sans", "sans-serif"],
                        "inter": ["Inter", "sans-serif"]
                    },
                    fontSize: {
                        "label-md": ["12px", { lineHeight: "16px", fontWeight: "600" }],
                        "body-sm": ["13px", { lineHeight: "20px", fontWeight: "400" }],
                        "headline-xl": ["40px", { lineHeight: "48px", fontWeight: "700" }],
                        "headline-xl-mobile": ["30px", { lineHeight: "38px", fontWeight: "700" }],
                        "body-md": ["15px", { lineHeight: "24px", fontWeight: "400" }],
                        "headline-lg-mobile": ["24px", { lineHeight: "32px", fontWeight: "700" }],
                        "display-hero-mobile": ["36px", { lineHeight: "44px", fontWeight: "800" }],
                        "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
                        "display-hero": ["56px", { lineHeight: "64px", fontWeight: "800" }],
                        "title-md": ["16px", { lineHeight: "24px", fontWeight: "600" }],
                        "headline-md": ["24px", { lineHeight: "32px", fontWeight: "600" }],
                        "headline-sm": ["20px", { lineHeight: "28px", fontWeight: "600" }],
                        "headline-lg": ["32px", { lineHeight: "40px", fontWeight: "700" }],
                        "label-caps": ["11px", { lineHeight: "16px", fontWeight: "700" }],
                        "label-lg": ["14px", { lineHeight: "20px", fontWeight: "600" }]
                    }
                }
            }
        };
    </script>

    <style>
        html, body {
            margin: 0;
            padding: 0;
        }
        body {
            overscroll-behavior: none;
            overflow-x: hidden;
        }
        ::-webkit-scrollbar {
            display: none;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        /* Layout 2 Kolom Terpisah (Sidebar Kiri + Konten Kanan) */
        .rp-shell {
            display: flex;
            align-items: stretch;
            width: 100%;
            min-height: 100vh;
        }
        .rp-sidebar-col {
            flex: 0 0 288px;
            width: 288px;
            position: sticky;
            top: 0;
            height: 100vh;
            z-index: 40;
            overflow-y: auto;
        }
        /* Memastikan partial sidebar (admin maupun mitra) ikut kolom ini dan tidak fixed menimpa konten */
        .rp-sidebar-col > aside {
            position: relative !important;
            left: auto !important;
            top: auto !important;
            width: 100% !important;
            height: 100% !important;
        }
        .rp-content-col {
            flex: 1 1 0%;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        /* Memastikan topbar menempel rapi di kolom kanan saja */
        .rp-topbar-slot {
            position: sticky;
            top: 0;
            z-index: 30;
            width: 100%;
        }
        .rp-topbar-slot > header {
            position: relative !important;
            top: auto !important;
            left: auto !important;
            right: auto !important;
            width: 100% !important;
        }
    </style>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="{{ asset('css/rp-ui.css') }}?v=2">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="{{ asset('js/rp-ui.js') }}?v=2" defer></script>
    @stack('head')
    @stack('styles')
</head>
<body class="bg-surface font-body-md text-on-surface antialiased">

    <div class="rp-shell">
        {{-- Kolom Kiri: Sidebar --}}
        <div class="rp-sidebar-col bg-surface-container-lowest">
            @include('partials.sidebar')
        </div>

        {{-- Kolom Kanan: Topbar + Halaman Konten --}}
        <div class="rp-content-col bg-surface">
            <div class="rp-topbar-slot">
                @include('partials.topbar')
            </div>

            <main class="flex-1 w-full">
                <div class="p-space-lg max-w-[1560px] mx-auto w-full">

                    {{-- Flash messages --}}
                    @if (session('success'))
                        <div class="mb-6 flex items-center gap-2 px-4 py-3 rounded-lg bg-[#F0FDF4] border border-[#DCFCE7] text-[#15803D] text-sm font-medium">
                            <span class="material-symbols-outlined text-[18px]">check_circle</span>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 flex items-center gap-2 px-4 py-3 rounded-lg bg-[#FEF2F2] border border-[#FEE2E2] text-[#B91C1C] text-sm font-medium">
                            <span class="material-symbols-outlined text-[18px]">error</span>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @if (session('info'))
                        <div class="mb-6 flex items-center gap-2 px-4 py-3 rounded-lg bg-[#F0F9FF] border border-[#BAE6FD] text-[#0284C7] text-sm font-medium">
                            <span class="material-symbols-outlined text-[18px]">info</span>
                            <span>{{ session('info') }}</span>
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
    </div>

    @stack('scripts')
</body>
</html>
