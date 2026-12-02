package com.gildedrose;

import java.util.ArrayList;
import java.util.List;

/**
 * Builds a wide inventory (every kind of item, around every boundary) and prints it
 * day after day. The output of the original code is saved once and compared afterwards.
 */
final class GoldenMaster {
    static final String[] NAMES = {
        "+5 Dexterity Vest",
        "Aged Brie",
        "Sulfuras, Hand of Ragnaros",
        "Backstage passes to a TAFKAL80ETC concert",
        "Conjured Mana Cake",
    };
    static final int[] SELL_INS = {-2, -1, 0, 1, 2, 5, 6, 7, 10, 11, 12, 15};
    static final int[] QUALITIES = {0, 1, 2, 3, 10, 48, 49, 50, 80};
    static final int DAYS = 20;

    private GoldenMaster() {
    }

    static String render() {
        List<Item> inventory = new ArrayList<>();
        for (String name : NAMES) {
            for (int sellIn : SELL_INS) {
                for (int quality : QUALITIES) {
                    inventory.add(new Item(name, sellIn, quality));
                }
            }
        }
        Item[] items = inventory.toArray(new Item[0]);
        GildedRose app = new GildedRose(items);
        StringBuilder out = new StringBuilder();
        for (int day = 0; day <= DAYS; day++) {
            out.append("-------- day ").append(day).append(" --------\n");
            for (Item item : items) {
                out.append(item).append('\n');
            }
            app.updateQuality();
        }
        return out.toString();
    }

    /** Run once on the original code to record the reference output. */
    public static void main(String[] args) throws Exception {
        java.nio.file.Files.writeString(java.nio.file.Path.of(args[0]), render());
    }
}
