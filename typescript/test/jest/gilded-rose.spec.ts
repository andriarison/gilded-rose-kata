import { GildedRose, Item } from '@/gilded-rose';

const vest = '+5 Dexterity Vest';
const brie = 'Aged Brie';
const sulfuras = 'Sulfuras, Hand of Ragnaros';
const pass = 'Backstage passes to a TAFKAL80ETC concert';
const conjured = 'Conjured Mana Cake';

type OneDayCase = [name: string, sellIn: number, quality: number, nextSellIn: number, nextQuality: number];

const cases: OneDayCase[] = [
  [vest, 10, 20, 9, 19],
  [vest, 1, 20, 0, 19],
  [vest, 0, 20, -1, 18],
  [vest, -5, 20, -6, 18],
  [vest, 5, 0, 4, 0],
  [vest, 0, 1, -1, 0],

  [brie, 2, 0, 1, 1],
  [brie, 0, 0, -1, 2],
  [brie, 5, 50, 4, 50],
  [brie, 0, 49, -1, 50],

  [sulfuras, 0, 80, 0, 80],
  [sulfuras, -1, 80, -1, 80],

  [pass, 15, 20, 14, 21],
  [pass, 11, 20, 10, 21],
  [pass, 10, 20, 9, 22],
  [pass, 6, 20, 5, 22],
  [pass, 5, 20, 4, 23],
  [pass, 1, 20, 0, 23],
  [pass, 0, 20, -1, 0],
  [pass, 10, 49, 9, 50],
  [pass, 5, 48, 4, 50],

  // Conjured items lose quality twice as fast as ordinary items.
  [conjured, 3, 6, 2, 4],
  [conjured, 0, 6, -1, 2],
  [conjured, 3, 1, 2, 0],
  [conjured, 0, 3, -1, 0],
  [conjured, 0, 50, -1, 46],
];

describe('GildedRose.updateQuality after one day', () => {
  it.each(cases)('%s (%i, %i) becomes (%i, %i)', (name, sellIn, quality, nextSellIn, nextQuality) => {
    const item = new Item(name, sellIn, quality);
    new GildedRose([item]).updateQuality();
    expect(item).toEqual({ name, sellIn: nextSellIn, quality: nextQuality });
  });
});
