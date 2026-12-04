<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;

/**
 * Builds a wide inventory (every kind of item, around every boundary) and prints it
 * day after day. The inventory is the same as in the Java version.
 */
final class GoldenMaster
{
    private const NAMES = [
        '+5 Dexterity Vest',
        'Aged Brie',
        'Sulfuras, Hand of Ragnaros',
        'Backstage passes to a TAFKAL80ETC concert',
        'Conjured Mana Cake',
    ];

    private const SELL_INS = [-2, -1, 0, 1, 2, 5, 6, 7, 10, 11, 12, 15];

    private const QUALITIES = [0, 1, 2, 3, 10, 48, 49, 50, 80];

    private const DAYS = 20;

    public static function render(): string
    {
        $items = self::inventory();
        $gildedRose = new GildedRose($items);
        $output = '';
        for ($day = 0; $day <= self::DAYS; $day++) {
            $output .= "-------- day {$day} --------\n" . implode("\n", $items) . "\n";
            $gildedRose->updateQuality();
        }

        return $output;
    }

    /**
     * @return Item[]
     */
    private static function inventory(): array
    {
        $items = [];
        foreach (self::NAMES as $name) {
            foreach (self::SELL_INS as $sellIn) {
                foreach (self::QUALITIES as $quality) {
                    $items[] = new Item($name, $sellIn, $quality);
                }
            }
        }

        return $items;
    }
}
