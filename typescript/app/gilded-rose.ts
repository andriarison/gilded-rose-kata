const AGED_BRIE = 'Aged Brie';
const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
const SULFURAS = 'Sulfuras, Hand of Ragnaros';
const CONJURED_PREFIX = 'Conjured';
const MIN_QUALITY = 0;
const MAX_QUALITY = 50;
const BACKSTAGE_FIRST_BONUS_DAYS = 10;
const BACKSTAGE_SECOND_BONUS_DAYS = 5;

export class Item {
  name: string;
  sellIn: number;
  quality: number;

  constructor(name, sellIn, quality) {
    this.name = name;
    this.sellIn = sellIn;
    this.quality = quality;
  }
}

export class GildedRose {
  items: Array<Item>;

  constructor(items = [] as Array<Item>) {
    this.items = items;
  }

  updateQuality(): Item[] {
    for (const item of this.items) {
      updateItem(item);
    }
    return this.items;
  }
}

function updateItem(item: Item): void {
  switch (item.name) {
    case SULFURAS:
      return;
    case AGED_BRIE:
      updateAgedBrie(item);
      return;
    case BACKSTAGE_PASSES:
      updateBackstagePasses(item);
      return;
    default:
      updateDegradingItem(item, item.name.startsWith(CONJURED_PREFIX) ? 2 : 1);
  }
}

function updateAgedBrie(item: Item): void {
  item.sellIn--;
  increaseQuality(item);
  if (item.sellIn < 0) increaseQuality(item);
}

function updateBackstagePasses(item: Item): void {
  const daysLeft = item.sellIn;
  item.sellIn--;
  if (item.sellIn < 0) {
    item.quality = MIN_QUALITY;
    return;
  }

  increaseQuality(item);
  if (daysLeft <= BACKSTAGE_FIRST_BONUS_DAYS) increaseQuality(item);
  if (daysLeft <= BACKSTAGE_SECOND_BONUS_DAYS) increaseQuality(item);
}

function updateDegradingItem(item: Item, dailyLoss: number): void {
  item.sellIn--;
  const loss = item.sellIn < 0 ? dailyLoss * 2 : dailyLoss;
  if (item.quality > MIN_QUALITY) item.quality = Math.max(MIN_QUALITY, item.quality - loss);
}

function increaseQuality(item: Item): void {
  if (item.quality < MAX_QUALITY) item.quality++;
}
