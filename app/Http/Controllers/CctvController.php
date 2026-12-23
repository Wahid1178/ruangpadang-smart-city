<?php

namespace App\Http\Controllers;

use App\Models\Cctv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CctvController extends Controller
{
    public function publicIndex()
    {
        $cctvs = Cctv::where('is_active', true)
            ->orderBy('kecamatan')
            ->orderBy('name')
            ->get();

        return view('cctv.index', compact('cctvs'));
    }

    /**
     * Proxy HLS (.m3u8, init.mp4, & segmen .m4s/.ts) agar bebas CORS dan bebas whitespace liar.
     */
    public function proxyStream(Request $request, Cctv $cctv, ?string $file = null)
    {
        abort_unless($cctv->is_active, 404);

        $cleanStreamUrl = Cctv::sanitizeStreamUrl($cctv->stream_url);
        $lastSlash      = strrpos($cleanStreamUrl, '/');
        abort_if($lastSlash === false, 404);

        $baseUrl     = substr($cleanStreamUrl, 0, $lastSlash + 1);
        $basePath    = parse_url($baseUrl, PHP_URL_PATH) ?: '/';
        $defaultFile = substr($cleanStreamUrl, $lastSlash + 1) ?: 'index.m3u8';
        $targetFile  = ltrim($file ?: $defaultFile, '/');

        // Cegah path traversal / SSRF
        if (str_contains($targetFile, '..') || str_contains($targetFile, '://')) {
            abort(403, 'Akses path tidak valid.');
        }

        $upstreamUrl = $baseUrl . $targetFile;
        $queryString = $request->getQueryString();
        if (! empty($queryString)) {
            $upstreamUrl .= '?' . $queryString;
        }

        try {
            $response = Http::withoutVerifying()
                ->timeout(15)
                ->withHeaders([
                    'Accept'     => '*/*',
                    'Origin'     => 'https://streamcctv.padang.go.id',
                    'Referer'    => 'https://streamcctv.padang.go.id/',
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36',
                ])
                ->get($upstreamUrl);

            if (! $response->successful()) {
                return response('Upstream HTTP ' . $response->status(), $response->status());
            }

            $body        = $response->body();
            $contentType = $response->header('Content-Type') ?: 'application/octet-stream';

            if (str_ends_with(strtolower($targetFile), '.m3u8')) {
                $body = ltrim($body, "\xEF\xBB\xBF \t\r\n");

                if (! str_starts_with($body, '#EXTM3U')) {
                    $snippet = mb_substr(strip_tags($body), 0, 200);
                    return response('Respons upstream bukan M3U8 valid: ' . ($snippet ?: '[kosong]'), 502);
                }

                $contentType = 'application/vnd.apple.mpegurl';
                $body = str_replace([$baseUrl, $basePath], '', $body);
            } elseif (str_ends_with(strtolower($targetFile), '.ts')) {
                $contentType = 'video/mp2t';
            } elseif (str_ends_with(strtolower($targetFile), '.m4s') || str_ends_with(strtolower($targetFile), '.mp4')) {
                $contentType = 'video/mp4';
            }

            // Buang spasi/karakter liar yang terlanjur masuk ke output buffer PHP
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            return response($body, 200, [
                'Content-Type'                 => $contentType,
                'Cache-Control'                => 'no-cache, no-store, must-revalidate',
                'Access-Control-Allow-Origin'  => '*',
                'Access-Control-Allow-Methods' => 'GET, OPTIONS',
            ]);
        } catch (\Throwable $e) {
            return response('Proxy Timeout/Error: ' . $e->getMessage(), 502);
        }
    }
}
