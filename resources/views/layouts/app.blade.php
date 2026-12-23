<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'RuangPadang') — Portal Wisata Kota Padang</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1" rel="stylesheet"/>

    <!-- Tailwind CDN + Config (sementara, nanti pindah ke Vite) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary-container": "#8b1e26",
                        "on-tertiary-fixed-variant": "#44474a",
                        "surface-dim": "#dadad7",
                        "on-primary-fixed": "#410007",
                        "on-secondary-fixed": "#261a00",
                        "on-surface-variant": "#574140",
                        "primary-fixed": "#ffdad8",
                        "tertiary-fixed": "#e1e2e6",
                        "surface-tint": "#a93539",
                        "surface-container-highest": "#e2e3e0",
                        "on-secondary-fixed-variant": "#5c4300",
                        "on-error": "#ffffff",
                        "outline-variant": "#debfbe",
                        "on-secondary": "#ffffff",
                        "surface-container": "#eeeeeb",
                        "on-tertiary": "#ffffff",
                        "on-surface": "#1a1c1b",
                        "inverse-on-surface": "#f1f1ee",
                        "error-container": "#ffdad6",
                        "tertiary-container": "#46494c",
                        "secondary-container": "#ffc641",
                        "inverse-surface": "#2f312f",
                        "tertiary": "#303336",
                        "secondary-fixed-dim": "#f6be39",
                        "tertiary-fixed-dim": "#c5c6ca",
                        "surface-variant": "#e2e3e0",
                        "secondary-fixed": "#ffdfa0",
                        "outline": "#8b7170",
                        "surface": "#f9f9f6",
                        "on-tertiary-container": "#b6b8bc",
                        "on-primary": "#ffffff",
                        "on-background": "#1a1c1b",
                        "surface-container-lowest": "#ffffff",
                        "on-secondary-container": "#715300",
                        "on-primary-fixed-variant": "#881c24",
                        "secondary": "#795900",
                        "background": "#f9f9f6",
                        "surface-container-low": "#f4f4f1",
                        "surface-container-high": "#e8e8e5",
                        "primary-fixed-dim": "#ffb3b1",
                        "on-tertiary-fixed": "#191c1f",
                        "on-error-container": "#93000a",
                        "surface-bright": "#f9f9f6",
                        "on-primary-container": "#ff9d9b",
                        "inverse-primary": "#ffb3b1",
                        "error": "#ba1a1a",
                        "primary": "#6b0212"
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                    spacing: {
                        "space-xl": "2.5rem",
                        margin: "2rem",
                        "space-sm": "0.5rem",
                        "space-md": "1rem",
                        "gutter-mobile": "1rem",
                        "space-xs": "0.25rem",
                        "space-lg": "1.5rem",
                        gutter: "1.5rem",
                        "margin-mobile": "1rem"
                    },
                    fontFamily: {
                        "body-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Plus Jakarta Sans"],
                        "title-md": ["Plus Jakarta Sans"],
                        "headline-xl-mobile": ["Plus Jakarta Sans"],
                        "headline-lg-mobile": ["Plus Jakarta Sans"],
                        "label-caps": ["Plus Jakarta Sans"],
                        "headline-sm": ["Plus Jakarta Sans"],
                        "headline-xl": ["Plus Jakarta Sans"],
                        "display-hero-mobile": ["Plus Jakarta Sans"],
                        "label-lg": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "body-md": ["Inter"],
                        "display-hero": ["Plus Jakarta Sans"]
                    },
                    fontSize: {
                        "body-sm": ["13px", {lineHeight: "20px", fontWeight: "400"}],
                        "body-lg": ["18px", {lineHeight: "28px", fontWeight: "400"}],
                        "label-md": ["12px", {lineHeight: "16px", fontWeight: "600"}],
                        "title-md": ["16px", {lineHeight: "24px", fontWeight: "600"}],
                        "headline-xl-mobile": ["30px", {lineHeight: "38px", fontWeight: "700"}],
                        "headline-lg-mobile": ["24px", {lineHeight: "32px", fontWeight: "700"}],
                        "label-caps": ["11px", {lineHeight: "16px", fontWeight: "700"}],
                        "headline-sm": ["20px", {lineHeight: "28px", fontWeight: "600"}],
                        "headline-xl": ["40px", {lineHeight: "48px", fontWeight: "700"}],
                        "display-hero-mobile": ["36px", {lineHeight: "44px", fontWeight: "800"}],
                        "label-lg": ["14px", {lineHeight: "20px", fontWeight: "600"}],
                        "headline-lg": ["32px", {lineHeight: "40px", fontWeight: "700"}],
                        "headline-md": ["24px", {lineHeight: "32px", fontWeight: "600"}],
                        "body-md": ["15px", {lineHeight: "24px", fontWeight: "400"}],
                        "display-hero": ["56px", {lineHeight: "64px", fontWeight: "800"}]
                    }
                }
            }
        }
    </script>

    <style>
        @layer base {
            html, body { margin: 0; padding: 0; }
            body { overscroll-behavior: none; }
            main > :first-child { margin-top: 0 !important; }
            main > :last-child { margin-bottom: 0 !important; }
        }
        ::-webkit-scrollbar { display: none; }
    </style>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="{{ asset('css/rp-ui.css') }}?v=2">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="{{ asset('js/rp-ui.js') }}?v=2" defer></script>

    @stack('head')
    @stack('styles')
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface antialiased">

    @include('layouts.navigation')

    <main class="w-full pt-20 bg-surface min-h-screen">
        @include('partials.flash')
        @yield('content')
    </main>

    @include('layouts.footer')

    @stack('scripts')
</body>
</html>
