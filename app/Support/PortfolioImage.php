<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class PortfolioImage
{
    public static function url(?string $path, string $fallback = 'assets/images/pfp.jpg'): string
    {
        if (! $path) {
            return asset($fallback);
        }

        return str_starts_with($path, 'assets/')
            ? asset($path)
            : Storage::disk('public')->url($path);
    }
}
