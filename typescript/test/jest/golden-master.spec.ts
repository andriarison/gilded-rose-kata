import { readFileSync } from 'fs';
import { join } from 'path';
import { GildedRose, Item } from '@/gilded-rose';

// Same inventory as the Java and PHP versions: every kind of item, around every boundary.
const NAMES = [
  '+5 Dexterity Vest',
  'Aged Brie',
  'Sulfuras, Hand of Ragnaros',
  'Backstage passes to a TAFKAL80ETC concert',
  'Conjured Mana Cake',
];
const SELL_INS = [-2, -1, 0, 1, 2, 5, 6, 7, 10, 11, 12, 15];
const QUALITIES = [0, 1, 2, 3, 10, 48, 49, 50, 80];
const DAYS = 20;

function createInventory(): Item[] {
  return NAMES.flatMap((name) =>
    SELL_INS.flatMap((sellIn) => QUALITIES.map((quality) => new Item(name, sellIn, quality))),
  );
}

function renderInventory(): string {
  const items = createInventory();
  const gildedRose = new GildedRose(items);
  let output = '';
  for (let day = 0; day <= DAYS; day++) {
    output += `-------- day ${day} --------\n`;
    output += items.map((item) => `${item.name}, ${item.sellIn}, ${item.quality}\n`).join('');
    gildedRose.updateQuality();
  }
  return output;
}

describe('GildedRose golden master', () => {
  it('matches the recorded inventory over 20 days', () => {
    const expected = readFileSync(join(__dirname, '../resources/golden-master.txt'), 'utf8');

    expect(renderInventory()).toBe(expected);
  });
});
