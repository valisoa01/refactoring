<?php

declare(strict_types=1);

namespace GildedRose\Domain;

final class Quality
{
    public const MIN_QUALITY = 0;

    public const MAX_QUALITY = 50;

    public static function clamp(int $quality): int
    {
        return max(self::MIN_QUALITY, min(self::MAX_QUALITY, $quality));
    }

    public static function increase(ItemState $item, int $amount = 1): ItemState
    {
        return $item->withQuality(self::clamp($item->quality() + $amount));
    }

    public static function decrease(ItemState $item, int $amount = 1): ItemState
    {
        return $item->withQuality(self::clamp($item->quality() - $amount));
    }
}
