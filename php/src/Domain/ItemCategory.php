<?php

declare(strict_types=1);

namespace GildedRose\Domain;

final class ItemCategory
{
    public const NORMAL = 'normal';

    public const AGED_BRIE = 'agedBrie';

    public const BACKSTAGE_PASS = 'backstagePass';

    public const SULFURAS = 'sulfuras';

    public const CONJURED = 'conjured';

    public const AGED_BRIE_NAME = 'Aged Brie';

    public const BACKSTAGE_PASS_NAME = 'Backstage passes to a TAFKAL80ETC concert';

    public const SULFURAS_NAME = 'Sulfuras, Hand of Ragnaros';

    public const CONJURED_NAME = 'Conjured';

    public static function fromItemName(string $itemName): string
    {
        if ($itemName === self::AGED_BRIE_NAME) {
            return self::AGED_BRIE;
        }

        if ($itemName === self::BACKSTAGE_PASS_NAME) {
            return self::BACKSTAGE_PASS;
        }

        if ($itemName === self::SULFURAS_NAME) {
            return self::SULFURAS;
        }

        if (str_starts_with($itemName, self::CONJURED_NAME)) {
            return self::CONJURED;
        }

        return self::NORMAL;
    }
}
