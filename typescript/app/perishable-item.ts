import type { Item } from './gilded-rose';
import type { StockItem } from './stock-item';

const MIN_QUALITY = 0;
const MAX_QUALITY = 50;

/**
 * An item with a sell-by date. Each kind of item only says how its quality changes
 * during the day, and what more happens once the date has passed.
 */
export abstract class PerishableItem implements StockItem {
  constructor(private readonly item: Item) {}

  endDay(): void {
    this.updateDailyQuality();
    this.item.sellIn--;
    if (this.item.sellIn < 0) {
      this.adjustExpiredQuality();
    }
  }

  protected abstract updateDailyQuality(): void;

  protected abstract adjustExpiredQuality(): void;

  protected daysLeft(): number {
    return this.item.sellIn;
  }

  /** Never goes above 50; an item already above 50 is left as it is. */
  protected increaseQuality(amount: number): void {
    if (this.item.quality < MAX_QUALITY) {
      this.item.quality = Math.min(this.item.quality + amount, MAX_QUALITY);
    }
  }

  /** Never goes below 0; an item already at 0 or below is left as it is. */
  protected decreaseQuality(amount: number): void {
    if (this.item.quality > MIN_QUALITY) {
      this.item.quality = Math.max(this.item.quality - amount, MIN_QUALITY);
    }
  }

  protected loseAllQuality(): void {
    this.item.quality = MIN_QUALITY;
  }
}
