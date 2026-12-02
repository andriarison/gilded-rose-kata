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
    case 'Sulfuras, Hand of Ragnaros':
      return;
    case 'Aged Brie':
      updateAgedBrie(item);
      return;
    case 'Backstage passes to a TAFKAL80ETC concert':
      updateBackstagePasses(item);
      return;
    default:
      updateDegradingItem(item, item.name.startsWith('Conjured') ? 2 : 1);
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
    item.quality = 0;
    return;
  }

  increaseQuality(item);
  if (daysLeft < 11) increaseQuality(item);
  if (daysLeft < 6) increaseQuality(item);
}

function updateDegradingItem(item: Item, dailyLoss: number): void {
  item.sellIn--;
  const loss = item.sellIn < 0 ? dailyLoss * 2 : dailyLoss;
  if (item.quality > 0) item.quality = Math.max(0, item.quality - loss);
}

function increaseQuality(item: Item): void {
  if (item.quality < 50) item.quality++;
}
