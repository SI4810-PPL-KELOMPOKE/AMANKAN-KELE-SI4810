<?php

namespace App\Models\Concerns;

use Carbon\Carbon;
use Illuminate\Support\Str;

trait HasEdukasiDisplay
{
    /**
     * Format tanggal ke format Indonesia (contoh: 2 Nov 2026 atau 30 Oktober 2026).
     */
    protected function formatTanggalIndonesia(?string $rawDate, string $fallback, bool $fullMonth = false): string
    {
        $bulanMap = $fullMonth
            ? [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
            ]
            : [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
            ];

        if (!empty($rawDate)) {
            try {
                $dt = Carbon::parse($rawDate);
                $defaultMonth = $fullMonth ? 'Oktober' : 'Okt';
                return $dt->day . ' ' . ($bulanMap[$dt->month] ?? $defaultMonth) . ' ' . $dt->year;
            } catch (\Throwable $e) {
                // Gunakan fallback di bawah
            }
        }

        return $fallback;
    }

    /**
     * Format jam dalam WIB (contoh: 15.00 WIB).
     */
    protected function formatJamWib(?string $rawDate, string $fallback): string
    {
        if (!empty($rawDate)) {
            try {
                return Carbon::parse($rawDate)->format('H.i') . ' WIB';
            } catch (\Throwable $e) {
                // Gunakan fallback di bawah
            }
        }

        return $fallback;
    }

    /**
     * Membuat ringkasan tampilan dari ringkasan khusus atau potongan isi.
     */
    protected function formatRingkasanText(?string $customSummary, ?string $body, int $limit = 150): string
    {
        if (!empty($customSummary)) {
            return $customSummary;
        }

        return Str::limit(trim(strip_tags((string) $body)), $limit);
    }

    /**
     * Menyelesaikan URL publik dari path lokal atau URL eksternal.
     */
    protected function resolvePublicAssetUrl(?string $path, string $subDir = ''): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        if ($subDir !== '') {
            $candidate = trim($subDir, '/') . '/' . basename($path);
            if (file_exists(public_path($candidate))) {
                return asset($candidate);
            }
        }

        if (file_exists(public_path($path))) {
            return asset($path);
        }

        return null;
    }
}

