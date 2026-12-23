<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Cctv extends Model
{
    protected $fillable = [
        'name',
        'kecamatan',
        'address',
        'latitude',
        'longitude',
        'stream_url',
        'use_proxy',
        'is_active',
    ];

    protected $casts = [
        'latitude'  => 'float',
        'longitude' => 'float',
        'use_proxy' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected function streamUrl(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => self::sanitizeStreamUrl($value),
        );
    }

    public static function sanitizeStreamUrl(string $url): string
    {
        $url   = trim($url);
        $parts = parse_url($url);

        if (! $parts || empty($parts['scheme']) || empty($parts['host'])) {
            return $url;
        }

        $clean = $parts['scheme'] . '://' . $parts['host'];
        if (! empty($parts['port'])) {
            $clean .= ':' . $parts['port'];
        }
        $clean .= $parts['path'] ?? '';

        return $clean;
    }

    public function getPlaybackUrlAttribute(): string
    {
        if (! $this->use_proxy) {
            return $this->stream_url;
        }

        $filename = basename(parse_url($this->stream_url, PHP_URL_PATH) ?: 'index.m3u8');

        return route('cctv.proxy', [
            'cctv' => $this->id,
            'file' => $filename,
        ]);
    }
}
