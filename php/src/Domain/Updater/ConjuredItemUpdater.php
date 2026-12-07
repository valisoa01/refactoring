<?php

declare(strict_types=1);

namespace GildedRose\Domain\Updater;

use GildedRose\Domain\ItemState;
use GildedRose\Domain\ItemUpdater;
use GildedRose\Domain\Quality;

final class ConjuredItemUpdater implements ItemUpdater
{
    public function update(ItemState $item): ItemState
    {
        $updatedItem = $item->withSellIn($item->sellIn() - 1);
        $degradation = $updatedItem->hasExpired() ? 4 : 2;

        return Quality::decrease($updatedItem, $degradation);
    }
}
