import { updateItem } from './domain/item-updaters';
import { ItemState } from './domain/item-state';

export class Item {
  name: string;
  sellIn: number;
  quality: number;

  constructor(name, sellIn, quality) {
    this.name = name;
    this.sellIn = sellIn;
    this.quality = quality;
  }
}

function toItemState(item: Item): ItemState {
  return {
    name: item.name,
    sellIn: item.sellIn,
    quality: item.quality,
  };
}

function applyItemState(item: Item, state: ItemState): void {
  item.sellIn = state.sellIn;
  item.quality = state.quality;
}

export class GildedRose {
  items: Array<Item>;

  constructor(items = [] as Array<Item>) {
    this.items = items;
  }

  updateQuality() {
    this.items.forEach((item) => {
      const updatedState = updateItem(toItemState(item));
      applyItemState(item, updatedState);
    });

    return this.items;
  }
}
