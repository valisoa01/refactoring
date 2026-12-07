export const ITEM_NAMES = {
  AGED_BRIE: 'Aged Brie',
  BACKSTAGE_PASS: 'Backstage passes to a TAFKAL80ETC concert',
  SULFURAS: 'Sulfuras, Hand of Ragnaros',
  CONJURED: 'Conjured',
} as const;

export type ItemCategory =
  | 'normal'
  | 'agedBrie'
  | 'backstagePass'
  | 'sulfuras'
  | 'conjured';

export function getItemCategory(name: string): ItemCategory {
  if (name === ITEM_NAMES.AGED_BRIE) {
    return 'agedBrie';
  }

  if (name === ITEM_NAMES.BACKSTAGE_PASS) {
    return 'backstagePass';
  }

  if (name === ITEM_NAMES.SULFURAS) {
    return 'sulfuras';
  }

  if (name.startsWith(ITEM_NAMES.CONJURED)) {
    return 'conjured';
  }

  return 'normal';
}
