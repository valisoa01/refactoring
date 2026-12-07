import { ItemState } from './item-state';

export const MIN_QUALITY = 0;
export const MAX_QUALITY = 50;

export function sanitizeNumber(value: number): number {
  return Number.isFinite(value) ? value : 0;
}

export function clampQuality(quality: number): number {
  const safeQuality = sanitizeNumber(quality);
  return Math.min(MAX_QUALITY, Math.max(MIN_QUALITY, safeQuality));
}

export function withSellIn(item: ItemState, sellIn: number): ItemState {
  return { ...item, sellIn: sanitizeNumber(sellIn) };
}

export function withQuality(item: ItemState, quality: number): ItemState {
  return { ...item, quality: clampQuality(quality) };
}

export function increaseQuality(item: ItemState, amount = 1): ItemState {
  return withQuality(item, item.quality + amount);
}

export function decreaseQuality(item: ItemState, amount = 1): ItemState {
  return withQuality(item, item.quality - amount);
}
