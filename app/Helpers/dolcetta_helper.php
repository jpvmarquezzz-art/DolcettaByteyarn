<?php

if (! function_exists('manila_now')) {

    function manila_now(): string
    {
        return (new DateTimeImmutable('now', new DateTimeZone('Asia/Manila')))->format('Y-m-d H:i:s');
    }
}

if (! function_exists('manila_today_bounds')) {

    function manila_today_bounds(): array
    {
        $today = (new DateTimeImmutable('now', new DateTimeZone('Asia/Manila')))->format('Y-m-d');

        return [$today . ' 00:00:00', $today . ' 23:59:59', $today];
    }
}

if (! function_exists('format_peso')) {

    function format_peso(string|int|float $amount): string
    {
        $raw = trim((string) $amount);
        if ($raw === '' || ! preg_match('/^-?\d+(?:\.\d+)?$/', $raw)) {
            return '₱0.00';
        }

        $negative = str_starts_with($raw, '-');
        if ($negative) {
            $raw = substr($raw, 1);
        }

        $parts    = explode('.', $raw, 2);
        $whole    = ltrim($parts[0], '0');
        $whole    = $whole === '' ? '0' : $whole;
        $fraction = substr(($parts[1] ?? '') . '00', 0, 2);

        $formattedWhole = preg_replace('/\B(?=(\d{3})+(?!\d))/', ',', $whole) ?? $whole;

        return ($negative ? '-' : '') . '₱' . $formattedWhole . '.' . $fraction;
    }
}

if (! function_exists('format_datetime_ph')) {

    function format_datetime_ph(?string $datetime): string
    {
        if ($datetime === null || trim($datetime) === '') {
            return '—';
        }

        try {
            $dt = new DateTimeImmutable($datetime, new DateTimeZone('Asia/Manila'));

            return $dt->format('M j, Y · g:i A');
        } catch (Throwable) {
            return esc($datetime);
        }
    }
}

if (! function_exists('stock_status_info')) {

    function stock_status_info(int $quantity): array
    {
        if ($quantity <= 0) {
            return [
                'label'    => 'Sold Out',
                'variant'  => 'sold-out',
                'is_low'   => false,
                'is_empty' => true,
            ];
        }

        if ($quantity <= 5) {
            return [
                'label'    => 'Low Stock',
                'variant'  => 'low-stock',
                'is_low'   => true,
                'is_empty' => false,
            ];
        }

        return [
            'label'    => 'In Stock',
            'variant'  => 'in-stock',
            'is_low'   => false,
            'is_empty' => false,
        ];
    }
}

if (! function_exists('safe_asset_url')) {

    function safe_asset_url(?string $relativePath, string $fallbackRelativePath): string
    {
        $clean = ltrim(str_replace('\\', '/', trim((string) $relativePath)), '/');

        if ($clean !== '' && ! str_contains($clean, '..')) {
            $fullPath = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $clean);
            if (is_file($fullPath)) {
                return base_url($clean);
            }
        }

        return base_url($fallbackRelativePath);
    }
}

if (! function_exists('product_image_url')) {
    function product_image_url(?string $path): string
    {
        return safe_asset_url($path, 'assets/images/fallback-product.png');
    }
}

if (! function_exists('avatar_image_url')) {
    function avatar_image_url(?string $path): string
    {
        return safe_asset_url($path, 'assets/images/fallback-avatar.png');
    }
}
