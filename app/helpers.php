<?php

if (! function_exists('media_url')) {
    function media_url(?string $path, ?string $fallback = null): string
    {
        if (! $path) {
            return $fallback ?? 'data:image/svg+xml;utf8,' . rawurlencode(
                '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">'
                . '<rect width="800" height="500" fill="#e2e8f0"/>'
                . '<text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#64748b" font-family="sans-serif" font-size="24">Foto Belum Tersedia</text>'
                . '</svg>'
            );
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
            return $path;
        }

        $clean = ltrim($path, '/');

        if (str_starts_with($clean, 'images/') || is_file(public_path($clean))) {
            return asset($clean);
        }

        if (str_starts_with($clean, 'storage/')) {
            return asset($clean);
        }

        return asset('storage/' . $clean);
    }
}

if (! function_exists('photo_credit')) {
    function photo_credit(?string $path): ?array
    {
        static $credits = null;

        if (! $path) {
            return null;
        }

        if ($credits === null) {
            $file = public_path('images/seed/credits.json');
            $credits = is_file($file) ? (json_decode(file_get_contents($file), true) ?: []) : [];
        }

        $item = $credits[ltrim($path, '/')] ?? $credits[basename($path)] ?? null;

        if (! is_array($item) || empty($item['source']) || empty($item['author'])) {
            return null;
        }

        return [
            'source' => $item['source'],
            'author' => $item['author'],
            'license' => $item['license'] ?? null,
        ];
    }
}
