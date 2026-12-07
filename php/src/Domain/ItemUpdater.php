<?php

declare(strict_types=1);

namespace GildedRose\Domain;

interface ItemUpdater
{
    public function update(ItemState $item): ItemState;
}
