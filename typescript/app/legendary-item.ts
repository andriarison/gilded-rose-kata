import type { StockItem } from './stock-item';

/** Never has to be sold and never loses quality. */
export class LegendaryItem implements StockItem {
  endDay(): void {}
}
