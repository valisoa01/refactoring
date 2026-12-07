<?php

declare(strict_types=1);

namespace GildedRose\Domain\Updater;

use GildedRose\Domain\ItemState;
use GildedRose\Domain\ItemUpdater;
use GildedRose\Domain\Quality;

final class AgedBrieUpdater implements ItemUpdater
{
    public function update(ItemState $item): ItemState
    {
        $updatedItem = $item->withSellIn($item->sellIn() - 1);
        $improvement = $updatedItem->hasExpired() ? 2 : 1;

        return Quality::increase($updatedItem, $improvement);
    }
}
