import { PerishableItem } from './perishable-item';

const DAILY_GAIN = 1;

export class AgedBrie extends PerishableItem {
  protected updateDailyQuality(): void {
    this.increaseQuality(DAILY_GAIN);
  }

  protected adjustExpiredQuality(): void {
    this.increaseQuality(DAILY_GAIN);
  }
}
