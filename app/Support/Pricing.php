<?php
namespace App\Support;

use Illuminate\Support\Carbon;

class Pricing
{
    const INSTAN = 14000;
    const HEMAT_DISCOUNT = 4000;
    // [jam batas masuk, jam jemput]: masuk sebelum 13.00 ikut jemput 14.00 (R9)
    const SLOTS = [[13, 14], [16, 17]];

    public static function fee(string $option): int
    {
        return $option === 'hemat' ? self::INSTAN - self::HEMAT_DISCOUNT : self::INSTAN;
    }

    public static function nextSlot(?Carbon $now = null): Carbon
    {
        $now ??= now();
        foreach (self::SLOTS as [$cut, $pick]) {
            if ($now->lt($now->copy()->setTime($cut, 0))) return $now->copy()->setTime($pick, 0);
        }
        return $now->copy()->addDay()->setTime(self::SLOTS[0][1], 0);
    }

    public static function cutoff(Carbon $slot): Carbon
    {
        foreach (self::SLOTS as [$cut, $pick]) if ($slot->hour === $pick) return $slot->copy()->setTime($cut, 0);
        return $slot->copy()->subHour();
    }

    public static function window(Carbon $slot): string
    {
        return $slot->copy()->addHour()->format('H.i') . '–' . $slot->copy()->addHours(3)->format('H.i');
    }

    public static function estFuel(int $packages): int
    {
        return 3000 + 500 * $packages;
    }

    public static function rp(int|float $n): string
    {
        return ($n < 0 ? '-' : '') . 'Rp' . number_format(abs($n), 0, ',', '.');
    }
}
