import { PerishableItem } from './perishable-item';

const FIRST_BONUS_DAYS = 10;
const SECOND_BONUS_DAYS = 5;

export class BackstagePass extends PerishableItem {
  protected updateDailyQuality(): void {
    this.increaseQuality(this.dailyGain());
  }

  protected adjustExpiredQuality(): void {
    this.loseAllQuality();
  }

  private dailyGain(): number {
    if (this.daysLeft() <= SECOND_BONUS_DAYS) return 3;
    if (this.daysLeft() <= FIRST_BONUS_DAYS) return 2;
    return 1;
  }
}
