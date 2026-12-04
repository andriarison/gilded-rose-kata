<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

/**
 * One rule per line, after a single day. The Conjured cases specify the new feature;
 * the others are characterization tests, recorded on the original code.
 */
final class GildedRoseTest extends TestCase
{
    private const VEST = '+5 Dexterity Vest';

    private const BRIE = 'Aged Brie';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const PASS = 'Backstage passes to a TAFKAL80ETC concert';

    private const CONJURED = 'Conjured Mana Cake';

    /**
     * @dataProvider itemsAfterOneDay
     */
    public function testUpdatesSellInAndQuality(
        string $name,
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality
    ): void {
        // Given
        $item = new Item($name, $sellIn, $quality);
        $gildedRose = new GildedRose([$item]);

        // When
        $gildedRose->updateQuality();

        // Then
        $this->assertSame("{$name}, {$expectedSellIn}, {$expectedQuality}", (string) $item);
    }

    /**
     * @return iterable<string, array{string, int, int, int, int}>
     */
    public static function itemsAfterOneDay(): iterable
    {
        yield 'normal item loses 1' => [self::VEST, 10, 20, 9, 19];
        yield 'normal item on its last day loses 1' => [self::VEST, 1, 20, 0, 19];
        yield 'normal item loses 2 once expired' => [self::VEST, 0, 20, -1, 18];
        yield 'normal item still loses 2 long after' => [self::VEST, -5, 20, -6, 18];
        yield 'normal item never goes below 0' => [self::VEST, 5, 0, 4, 0];
        yield 'expired normal item never goes below 0' => [self::VEST, 0, 1, -1, 0];

        yield 'brie gains 1' => [self::BRIE, 2, 0, 1, 1];
        yield 'brie gains 2 once expired' => [self::BRIE, 0, 0, -1, 2];
        yield 'brie never goes above 50' => [self::BRIE, 5, 50, 4, 50];
        yield 'expired brie never goes above 50' => [self::BRIE, 0, 49, -1, 50];

        yield 'sulfuras never changes' => [self::SULFURAS, 0, 80, 0, 80];
        yield 'expired sulfuras never changes' => [self::SULFURAS, -1, 80, -1, 80];

        yield 'pass gains 1 far from the concert' => [self::PASS, 15, 20, 14, 21];
        yield 'pass gains 1 at 11 days' => [self::PASS, 11, 20, 10, 21];
        yield 'pass gains 2 at 10 days' => [self::PASS, 10, 20, 9, 22];
        yield 'pass gains 2 at 6 days' => [self::PASS, 6, 20, 5, 22];
        yield 'pass gains 3 at 5 days' => [self::PASS, 5, 20, 4, 23];
        yield 'pass gains 3 on the last day' => [self::PASS, 1, 20, 0, 23];
        yield 'pass is worthless after the concert' => [self::PASS, 0, 20, -1, 0];
        yield 'pass at 10 days never goes above 50' => [self::PASS, 10, 49, 9, 50];
        yield 'pass at 5 days never goes above 50' => [self::PASS, 5, 48, 4, 50];

        yield 'conjured item loses 2' => [self::CONJURED, 3, 6, 2, 4];
        yield 'conjured item loses 4 once expired' => [self::CONJURED, 0, 6, -1, 2];
        yield 'conjured item never goes below 0' => [self::CONJURED, 3, 1, 2, 0];
        yield 'expired conjured item never goes below 0' => [self::CONJURED, 0, 3, -1, 0];
        yield 'expired conjured item at 50 loses 4' => [self::CONJURED, 0, 50, -1, 46];
    }
}
