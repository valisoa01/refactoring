import { getItemCategory, ItemCategory } from './item-category';
import { ItemState } from './item-state';
import { decreaseQuality, increaseQuality, withQuality, withSellIn } from './quality';

export type ItemUpdater = (item: ItemState) => ItemState;

function advanceSellIn(item: ItemState): ItemState {
  return withSellIn(item, item.sellIn - 1);
}

function hasExpired(item: ItemState): boolean {
  return item.sellIn < 0;
}

function backstageQualityIncrease(sellIn: number): number {
  if (sellIn < 6) {
    return 3;
  }

  if (sellIn < 11) {
    return 2;
  }

  return 1;
}

export function updateNormalItem(item: ItemState): ItemState {
  const updatedItem = advanceSellIn(item);
  const degradation = hasExpired(updatedItem) ? 2 : 1;

  return decreaseQuality(updatedItem, degradation);
}

export function updateConjuredItem(item: ItemState): ItemState {
  const updatedItem = advanceSellIn(item);
  const degradation = hasExpired(updatedItem) ? 4 : 2;

  return decreaseQuality(updatedItem, degradation);
}

export function updateAgedBrie(item: ItemState): ItemState {
  const updatedItem = advanceSellIn(item);
  const improvement = hasExpired(updatedItem) ? 2 : 1;

  return increaseQuality(updatedItem, improvement);
}

export function updateBackstagePass(item: ItemState): ItemState {
  const improvement = backstageQualityIncrease(item.sellIn);
  const updatedItem = advanceSellIn(item);

  if (hasExpired(updatedItem)) {
    return withQuality(updatedItem, 0);
  }

  return increaseQuality(updatedItem, improvement);
}

export function updateSulfuras(item: ItemState): ItemState {
  return item;
}

const updatersByCategory: Record<ItemCategory, ItemUpdater> = {
  normal: updateNormalItem,
  agedBrie: updateAgedBrie,
  backstagePass: updateBackstagePass,
  sulfuras: updateSulfuras,
  conjured: updateConjuredItem,
};

export function updateItem(item: ItemState): ItemState {
  const category = getItemCategory(item.name);

  return updatersByCategory[category](item);
}
