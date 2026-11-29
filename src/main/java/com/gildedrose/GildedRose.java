package com.gildedrose;

class GildedRose {
    private static final String AGED_BRIE = "Aged Brie";
    private static final String BACKSTAGE_PASSES = "Backstage passes to a TAFKAL80ETC concert";
    private static final String SULFURAS = "Sulfuras, Hand of Ragnaros";
    private static final String CONJURED_PREFIX = "Conjured";
    private static final int MIN_QUALITY = 0;
    private static final int MAX_QUALITY = 50;
    private static final int BACKSTAGE_FIRST_BONUS_DAYS = 10;
    private static final int BACKSTAGE_SECOND_BONUS_DAYS = 5;

    Item[] items;

    public GildedRose(Item[] items) {
        this.items = items;
    }

    public void updateQuality() {
        for (Item item : items) {
            updateItem(item);
        }
    }

    private static void updateItem(Item item) {
        switch (item.name) {
            case SULFURAS -> {
                // Legendary item: never sold, never loses quality.
            }
            case AGED_BRIE -> updateAgedBrie(item);
            case BACKSTAGE_PASSES -> updateBackstagePasses(item);
            default -> {
                if (item.name.startsWith(CONJURED_PREFIX)) {
                    updateConjuredItem(item);
                } else {
                    updateNormalItem(item);
                }
            }
        }
    }

    private static void updateAgedBrie(Item item) {
        item.sellIn = item.sellIn - 1;
        increaseQuality(item, isExpired(item) ? 2 : 1);
    }

    /** Thresholds are checked on the days left before the update (10 and 5 days). */
    private static void updateBackstagePasses(Item item) {
        int increase = 1;
        if (item.sellIn <= BACKSTAGE_FIRST_BONUS_DAYS) {
            increase++;
        }
        if (item.sellIn <= BACKSTAGE_SECOND_BONUS_DAYS) {
            increase++;
        }
        increaseQuality(item, increase);
        item.sellIn = item.sellIn - 1;
        if (isExpired(item)) {
            item.quality = 0;
        }
    }

    private static void updateNormalItem(Item item) {
        item.sellIn = item.sellIn - 1;
        decreaseQuality(item, isExpired(item) ? 2 : 1);
    }

    /** Degrades twice as fast as a normal item. */
    private static void updateConjuredItem(Item item) {
        item.sellIn = item.sellIn - 1;
        decreaseQuality(item, isExpired(item) ? 4 : 2);
    }

    private static boolean isExpired(Item item) {
        return item.sellIn < 0;
    }

    /** Never goes above 50; an item already above 50 is left as it is. */
    private static void increaseQuality(Item item, int amount) {
        if (item.quality < MAX_QUALITY) {
            item.quality = Math.min(item.quality + amount, MAX_QUALITY);
        }
    }

    /** Never goes below 0; an item already at 0 or below is left as it is. */
    private static void decreaseQuality(Item item, int amount) {
        if (item.quality > MIN_QUALITY) {
            item.quality = Math.max(item.quality - amount, MIN_QUALITY);
        }
    }
}
