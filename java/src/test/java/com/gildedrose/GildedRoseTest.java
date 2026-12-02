package com.gildedrose;

import static org.junit.jupiter.api.Assertions.assertEquals;

import org.junit.jupiter.params.ParameterizedTest;
import org.junit.jupiter.params.provider.CsvSource;

/**
 * Characterization tests: they describe what the code does today, one rule per line,
 * after a single day. They do not judge whether the behaviour is right.
 */
class GildedRoseTest {
    private static final String VEST = "+5 Dexterity Vest";
    private static final String BRIE = "Aged Brie";
    private static final String SULFURAS = "Sulfuras, Hand of Ragnaros";
    private static final String PASS = "Backstage passes to a TAFKAL80ETC concert";

    private static Item afterOneDay(String name, int sellIn, int quality) {
        Item item = new Item(name, sellIn, quality);
        new GildedRose(new Item[] {item}).updateQuality();
        return item;
    }

    @ParameterizedTest(name = "{0} ({1}, {2}) -> ({3}, {4})")
    @CsvSource(delimiter = '|', value = {
        // normal item
        VEST + "| 10| 20|  9| 19",
        VEST + "|  1| 20|  0| 19",
        VEST + "|  0| 20| -1| 18",
        VEST + "| -5| 20| -6| 18",
        VEST + "|  5|  0|  4|  0",
        VEST + "|  0|  1| -1|  0",
        // Aged Brie
        BRIE + "|  2|  0|  1|  1",
        BRIE + "|  0|  0| -1|  2",
        BRIE + "|  5| 50|  4| 50",
        BRIE + "|  0| 49| -1| 50",
        // Sulfuras never changes
        SULFURAS + "|  0| 80|  0| 80",
        SULFURAS + "| -1| 80| -1| 80",
        // Backstage passes
        PASS + "| 15| 20| 14| 21",
        PASS + "| 11| 20| 10| 21",
        PASS + "| 10| 20|  9| 22",
        PASS + "|  6| 20|  5| 22",
        PASS + "|  5| 20|  4| 23",
        PASS + "|  1| 20|  0| 23",
        PASS + "|  0| 20| -1|  0",
        PASS + "| 10| 49|  9| 50",
        PASS + "|  5| 48|  4| 50",
        // Conjured items degrade twice as fast as normal items
        "Conjured Mana Cake|  3|  6|  2|  4",
        "Conjured Mana Cake|  0|  6| -1|  2",
        "Conjured Mana Cake|  3|  1|  2|  0",
        "Conjured Mana Cake|  0|  3| -1|  0",
        "Conjured Mana Cake|  0| 50| -1| 46",
    })
    void updatesSellInAndQuality(String name, int sellIn, int quality, int expectedSellIn, int expectedQuality) {
        Item item = afterOneDay(name.trim(), sellIn, quality);
        assertEquals(expectedSellIn, item.sellIn, "sellIn");
        assertEquals(expectedQuality, item.quality, "quality");
    }
}
