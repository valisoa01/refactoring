import { Item, GildedRose } from '@/gilded-rose';
import { updateItem } from '@/domain/item-updaters';
import { ItemState } from '@/domain/item-state';

function updateSingleItem(item: Item): Item {
  const gildedRose = new GildedRose([item]);
  gildedRose.updateQuality();

  return item;
}

describe('Gilded Rose', () => {
  describe('normal items', () => {
    it('degrades quality by one before the expiration date', () => {
      const item = updateSingleItem(new Item('+5 Dexterity Vest', 10, 20));

      expect(item.sellIn).toBe(9);
      expect(item.quality).toBe(19);
    });

    it('degrades quality twice as fast after the expiration date', () => {
      const item = updateSingleItem(new Item('+5 Dexterity Vest', 0, 20));

      expect(item.sellIn).toBe(-1);
      expect(item.quality).toBe(18);
    });

    it('never lets quality become negative', () => {
      const item = updateSingleItem(new Item('+5 Dexterity Vest', 0, 0));

      expect(item.quality).toBe(0);
    });
  });

  describe('Aged Brie', () => {
    it('improves quality as time passes', () => {
      const item = updateSingleItem(new Item('Aged Brie', 2, 0));

      expect(item.sellIn).toBe(1);
      expect(item.quality).toBe(1);
    });

    it('improves quality twice as fast after the expiration date', () => {
      const item = updateSingleItem(new Item('Aged Brie', 0, 10));

      expect(item.sellIn).toBe(-1);
      expect(item.quality).toBe(12);
    });

    it('never lets quality exceed fifty', () => {
      const item = updateSingleItem(new Item('Aged Brie', 2, 50));

      expect(item.quality).toBe(50);
    });
  });

  describe('Sulfuras, Hand of Ragnaros', () => {
    it('never changes its sellIn date or quality', () => {
      const item = updateSingleItem(new Item('Sulfuras, Hand of Ragnaros', 0, 80));

      expect(item.sellIn).toBe(0);
      expect(item.quality).toBe(80);
    });
  });

  describe('Backstage passes to a TAFKAL80ETC concert', () => {
    it('improves quality by one when more than ten days remain', () => {
      const item = updateSingleItem(
        new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20)
      );

      expect(item.sellIn).toBe(14);
      expect(item.quality).toBe(21);
    });

    it('improves quality by two when ten days or fewer remain', () => {
      const item = updateSingleItem(
        new Item('Backstage passes to a TAFKAL80ETC concert', 10, 20)
      );

      expect(item.sellIn).toBe(9);
      expect(item.quality).toBe(22);
    });

    it('improves quality by three when five days or fewer remain', () => {
      const item = updateSingleItem(
        new Item('Backstage passes to a TAFKAL80ETC concert', 5, 20)
      );

      expect(item.sellIn).toBe(4);
      expect(item.quality).toBe(23);
    });

    it('drops quality to zero after the concert', () => {
      const item = updateSingleItem(
        new Item('Backstage passes to a TAFKAL80ETC concert', 0, 20)
      );

      expect(item.sellIn).toBe(-1);
      expect(item.quality).toBe(0);
    });

    it('never lets quality exceed fifty', () => {
      const item = updateSingleItem(
        new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49)
      );

      expect(item.quality).toBe(50);
    });
  });

  describe('Conjured items', () => {
    it('degrades quality twice as fast as a normal item', () => {
      const item = updateSingleItem(new Item('Conjured Mana Cake', 3, 6));

      expect(item.sellIn).toBe(2);
      expect(item.quality).toBe(4);
    });

    it('degrades quality by four after the expiration date', () => {
      const item = updateSingleItem(new Item('Conjured Mana Cake', 0, 6));

      expect(item.sellIn).toBe(-1);
      expect(item.quality).toBe(2);
    });

    it('never lets quality become negative', () => {
      const item = updateSingleItem(new Item('Conjured Mana Cake', -1, 1));

      expect(item.quality).toBe(0);
    });
  });

  describe('unknown items', () => {
    it('falls back to the normal item behaviour', () => {
      const item = updateSingleItem(new Item('Unknown product', 0, 10));

      expect(item.sellIn).toBe(-1);
      expect(item.quality).toBe(8);
    });
  });

  describe('immutability', () => {
    it('does not mutate the input state', () => {
      const state: ItemState = { name: 'Aged Brie', sellIn: 2, quality: 0 };

      const updatedState = updateItem(state);

      expect(state).toEqual({ name: 'Aged Brie', sellIn: 2, quality: 0 });
      expect(updatedState).not.toBe(state);
    });
  });
});
