import { StandardItem } from './standard-item';

/** Degrades twice as fast as a standard item. */
export class ConjuredItem extends StandardItem {
  protected dailyLoss(): number {
    return 2 * super.dailyLoss();
  }
}
