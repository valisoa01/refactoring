<?php

declare(strict_types=1);

namespace GildedRose\Domain\Updater;

use GildedRose\Domain\ItemState;
use GildedRose\Domain\ItemUpdater;

final class SulfurasUpdater implements ItemUpdater
{
    public function update(ItemState $item): ItemState
    {
        return $item;
    }
}
