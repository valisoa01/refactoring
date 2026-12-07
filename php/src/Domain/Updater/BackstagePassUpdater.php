<?php

declare(strict_types=1);

namespace GildedRose\Domain\Updater;

use GildedRose\Domain\ItemState;
use GildedRose\Domain\ItemUpdater;
use GildedRose\Domain\Quality;

final class BackstagePassUpdater implements ItemUpdater
{
    public function update(ItemState $item): ItemState
    {
        $improvement = $this->qualityImprovement($item->sellIn());
        $updatedItem = $item->withSellIn($item->sellIn() - 1);

        if ($updatedItem->hasExpired()) {
            return $updatedItem->withQuality(0);
        }

        return Quality::increase($updatedItem, $improvement);
    }

    private function qualityImprovement(int $sellIn): int
    {
        if ($sellIn < 6) {
            return 3;
        }

        if ($sellIn < 11) {
            return 2;
        }

        return 1;
    }
}
