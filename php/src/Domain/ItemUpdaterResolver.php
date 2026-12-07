<?php

declare(strict_types=1);

namespace GildedRose\Domain;

use GildedRose\Domain\Updater\AgedBrieUpdater;
use GildedRose\Domain\Updater\BackstagePassUpdater;
use GildedRose\Domain\Updater\ConjuredItemUpdater;
use GildedRose\Domain\Updater\NormalItemUpdater;
use GildedRose\Domain\Updater\SulfurasUpdater;

final class ItemUpdaterResolver
{
    /**
     * @var array<string, ItemUpdater>
     */
    private array $updaters;

    public function __construct()
    {
        $this->updaters = [
            ItemCategory::NORMAL => new NormalItemUpdater(),
            ItemCategory::AGED_BRIE => new AgedBrieUpdater(),
            ItemCategory::BACKSTAGE_PASS => new BackstagePassUpdater(),
            ItemCategory::SULFURAS => new SulfurasUpdater(),
            ItemCategory::CONJURED => new ConjuredItemUpdater(),
        ];
    }

    public function resolve(string $itemName): ItemUpdater
    {
        $category = ItemCategory::fromItemName($itemName);

        return $this->updaters[$category] ?? $this->updaters[ItemCategory::NORMAL];
    }
}
