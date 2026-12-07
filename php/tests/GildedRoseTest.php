<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\Domain\ItemState;
use GildedRose\Domain\Updater\NormalItemUpdater;
use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    public function testNormalItemLosesOneQualityBeforeExpiration(): void
    {
        $item = $this->updateSingleItem(new Item('+5 Dexterity Vest', 10, 20));

        $this->assertSame(9, $item->sellIn);
        $this->assertSame(19, $item->quality);
    }

    public function testNormalItemLosesTwoQualityAfterExpiration(): void
    {
        $item = $this->updateSingleItem(new Item('+5 Dexterity Vest', 0, 20));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(18, $item->quality);
    }

    public function testNormalItemQualityNeverBecomesNegative(): void
    {
        $item = $this->updateSingleItem(new Item('+5 Dexterity Vest', 0, 0));

        $this->assertSame(0, $item->quality);
    }

    public function testAgedBrieImprovesQuality(): void
    {
        $item = $this->updateSingleItem(new Item('Aged Brie', 2, 0));

        $this->assertSame(1, $item->sellIn);
        $this->assertSame(1, $item->quality);
    }

    public function testAgedBrieImprovesQualityTwiceAsFastAfterExpiration(): void
    {
        $item = $this->updateSingleItem(new Item('Aged Brie', 0, 10));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(12, $item->quality);
    }

    public function testAgedBrieQualityNeverExceedsFifty(): void
    {
        $item = $this->updateSingleItem(new Item('Aged Brie', 2, 50));

        $this->assertSame(50, $item->quality);
    }

    public function testSulfurasNeverChanges(): void
    {
        $item = $this->updateSingleItem(new Item('Sulfuras, Hand of Ragnaros', 0, 80));

        $this->assertSame(0, $item->sellIn);
        $this->assertSame(80, $item->quality);
    }

    public function testBackstagePassImprovesQualityByOneWhenMoreThanTenDaysRemain(): void
    {
        $item = $this->updateSingleItem(
            new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20)
        );

        $this->assertSame(14, $item->sellIn);
        $this->assertSame(21, $item->quality);
    }

    public function testBackstagePassImprovesQualityByTwoWhenTenDaysOrLessRemain(): void
    {
        $item = $this->updateSingleItem(
            new Item('Backstage passes to a TAFKAL80ETC concert', 10, 20)
        );

        $this->assertSame(9, $item->sellIn);
        $this->assertSame(22, $item->quality);
    }

    public function testBackstagePassImprovesQualityByThreeWhenFiveDaysOrLessRemain(): void
    {
        $item = $this->updateSingleItem(
            new Item('Backstage passes to a TAFKAL80ETC concert', 5, 20)
        );

        $this->assertSame(4, $item->sellIn);
        $this->assertSame(23, $item->quality);
    }

    public function testBackstagePassQualityDropsToZeroAfterConcert(): void
    {
        $item = $this->updateSingleItem(
            new Item('Backstage passes to a TAFKAL80ETC concert', 0, 20)
        );

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(0, $item->quality);
    }

    public function testBackstagePassQualityNeverExceedsFifty(): void
    {
        $item = $this->updateSingleItem(
            new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49)
        );

        $this->assertSame(50, $item->quality);
    }

    public function testConjuredItemDegradesTwiceAsFastAsNormalItem(): void
    {
        $item = $this->updateSingleItem(new Item('Conjured Mana Cake', 3, 6));

        $this->assertSame(2, $item->sellIn);
        $this->assertSame(4, $item->quality);
    }

    public function testConjuredItemDegradesByFourAfterExpiration(): void
    {
        $item = $this->updateSingleItem(new Item('Conjured Mana Cake', 0, 6));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(2, $item->quality);
    }

    public function testConjuredItemQualityNeverBecomesNegative(): void
    {
        $item = $this->updateSingleItem(new Item('Conjured Mana Cake', -1, 1));

        $this->assertSame(0, $item->quality);
    }

    public function testUnknownItemFallsBackToNormalBehaviour(): void
    {
        $item = $this->updateSingleItem(new Item('Unknown product', 0, 10));

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(8, $item->quality);
    }

    public function testUpdaterDoesNotMutateInputState(): void
    {
        $state = new ItemState('Aged Brie', 2, 0);

        $updatedState = (new NormalItemUpdater())->update($state);

        $this->assertSame(2, $state->sellIn());
        $this->assertSame(0, $state->quality());
        $this->assertNotSame($state, $updatedState);
    }

    private function updateSingleItem(Item $item): Item
    {
        $gildedRose = new GildedRose([$item]);
        $gildedRose->updateQuality();

        return $item;
    }
}
