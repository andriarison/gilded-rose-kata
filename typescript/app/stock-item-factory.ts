import { AgedBrie } from './aged-brie';
import { BackstagePass } from './backstage-pass';
import { ConjuredItem } from './conjured-item';
import type { Item } from './gilded-rose';
import { LegendaryItem } from './legendary-item';
import { StandardItem } from './standard-item';
import type { StockItem } from './stock-item';

const AGED_BRIE = 'Aged Brie';
const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
const SULFURAS = 'Sulfuras, Hand of Ragnaros';
const CONJURED_PREFIX = 'Conjured';

/** The only place that knows which item name follows which rule. */
export function createStockItem(item: Item): StockItem {
  switch (item.name) {
    case AGED_BRIE:
      return new AgedBrie(item);
    case BACKSTAGE_PASSES:
      return new BackstagePass(item);
    case SULFURAS:
      return new LegendaryItem();
    default:
      return item.name.startsWith(CONJURED_PREFIX) ? new ConjuredItem(item) : new StandardItem(item);
  }
}
