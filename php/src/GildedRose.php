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
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        if ($item->name === self::SULFURAS) {
            return;
        }

        $this->updateDailyQuality($item);
        $item->sellIn--;
        if ($this->isExpired($item)) {
            $this->adjustExpiredQuality($item);
        }
    }

    private function updateDailyQuality(Item $item): void
    {
        switch ($item->name) {
            case self::AGED_BRIE:
                $this->increaseQuality($item);
                break;
            case self::BACKSTAGE_PASSES:
                $this->increaseBackstagePassesQuality($item);
                break;
            default:
                $this->decreaseQuality($item);
        }
    }

    private function adjustExpiredQuality(Item $item): void
    {
        switch ($item->name) {
            case self::AGED_BRIE:
                $this->increaseQuality($item);
                break;
            case self::BACKSTAGE_PASSES:
                $item->quality = self::MIN_QUALITY;
                break;
            default:
                $this->decreaseQuality($item);
        }
    }

    private function increaseBackstagePassesQuality(Item $item): void
    {
        $this->increaseQuality($item);
        if ($item->sellIn <= self::BACKSTAGE_FIRST_BONUS_DAYS) {
            $this->increaseQuality($item);
        }
        if ($item->sellIn <= self::BACKSTAGE_SECOND_BONUS_DAYS) {
            $this->increaseQuality($item);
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
