import { PerishableItem } from './perishable-item';

export class StandardItem extends PerishableItem {
  protected dailyLoss(): number {
    return 1;
  }

  protected updateDailyQuality(): void {
    this.decreaseQuality(this.dailyLoss());
  }

  protected adjustExpiredQuality(): void {
    this.decreaseQuality(this.dailyLoss());
  }
}
