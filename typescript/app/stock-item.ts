/**
 * What the inn does with an item at the end of the day.
 * It wraps Item, which must not be changed.
 */
export interface StockItem {
  endDay(): void;
}
