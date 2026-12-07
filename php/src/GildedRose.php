<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Domain\ItemState;
use GildedRose\Domain\ItemUpdaterResolver;

final class GildedRose
{
    private ItemUpdaterResolver $resolver;

    /**import {constants} from "node:fs";

constants MIN_QUALITY = 0, MAX_QUALITY = 50,
  helpers

     * @param Item[] $items
     */
    public function __construct(
        private array $items,
        ?ItemUpdaterResolver $resolver = null
    ) {
        $this->resolver = $resolver ?? new ItemUpdaterResolver();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $updater = $this->resolver->resolve($item->name);
            $updatedState = $updater->update($this->toItemState($item));

            $this->applyUpdatedState($item, $updatedState);
        }
    }

    private function toItemState(Item $item): ItemState
    {
        return new ItemState($item->name, $item->sellIn, $item->quality);
    }

    private function applyUpdatedState(Item $item, ItemState $state): void
    {
        $item->sellIn = $state->sellIn();
        $item->quality = $state->quality();
    }
}
