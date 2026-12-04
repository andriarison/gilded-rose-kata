<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const MIN_QUALITY = 0;

    private const MAX_QUALITY = 50;

    private const BACKSTAGE_FIRST_BONUS_DAYS = 10;

    private const BACKSTAGE_SECOND_BONUS_DAYS = 5;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $isAgedBrie = $item->name === self::AGED_BRIE;
            $isBackstagePasses = $item->name === self::BACKSTAGE_PASSES;
            $isSulfuras = $item->name === self::SULFURAS;

            if (! $isAgedBrie && ! $isBackstagePasses) {
                if (! $isSulfuras) {
                    $this->decreaseQuality($item);
                }
            } else {
                $this->increaseQuality($item);
                if ($isBackstagePasses) {
                    if ($item->sellIn <= self::BACKSTAGE_FIRST_BONUS_DAYS) {
                        $this->increaseQuality($item);
                    }
                    if ($item->sellIn <= self::BACKSTAGE_SECOND_BONUS_DAYS) {
                        $this->increaseQuality($item);
                    }
                }
            }

            if (! $isSulfuras) {
                $item->sellIn--;
            }

            if ($this->isExpired($item)) {
                if (! $isAgedBrie) {
                    if (! $isBackstagePasses) {
                        if (! $isSulfuras) {
                            $this->decreaseQuality($item);
                        }
                    } else {
                        $item->quality = self::MIN_QUALITY;
                    }
                } else {
                    $this->increaseQuality($item);
                }
            }
        }
    }

    private function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality++;
        }
    }

    private function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality--;
        }
    }
}
