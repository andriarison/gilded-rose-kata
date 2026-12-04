<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * The only place that knows which item name follows which rule.
 */
final class StockItemFactory
{
    private const AGED_BRIE = 'Aged Brie';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const CONJURED_PREFIX = 'Conjured';

    public static function fromItem(Item $item): StockItem
    {
        return match ($item->name) {
            self::AGED_BRIE => new AgedBrie($item),
            self::BACKSTAGE_PASSES => new BackstagePass($item),
            self::SULFURAS => new LegendaryItem(),
            default => self::fromOrdinaryItem($item),
        };
    }

    private static function fromOrdinaryItem(Item $item): StockItem
    {
        if (str_starts_with($item->name, self::CONJURED_PREFIX)) {
            return new ConjuredItem($item);
        }

        return new StandardItem($item);
    }
}
