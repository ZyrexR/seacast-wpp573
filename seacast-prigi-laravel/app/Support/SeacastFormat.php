<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

final class SeacastFormat
{
    private const MONTHS_SHORT = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];

    private const MONTHS_LONG = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    public static function integer(int|float|string|null $value): string
    {
        return number_format((float) ($value ?? 0), 0, ',', '.');
    }

    public static function decimal(int|float|string|null $value, int $precision = 2): string
    {
        return number_format((float) ($value ?? 0), $precision, ',', '.');
    }

    public static function date(CarbonInterface|string $value, bool $long = false): string
    {
        $date = $value instanceof CarbonInterface ? $value : Carbon::parse($value);
        $month = ($long ? self::MONTHS_LONG : self::MONTHS_SHORT)[$date->month];

        return $date->format('d') . ' ' . $month . ' ' . $date->format('Y');
    }
}
