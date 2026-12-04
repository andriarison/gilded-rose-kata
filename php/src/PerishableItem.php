<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * An item with a sell-by date. Each kind of item only says how its quality changes
 * during the day, and what more happens once the date has passed.
 */
abstract class PerishableItem implements StockItem
{
    private const MIN_QUALITY = 0;

    private const MAX_QUALITY = 50;

    public function __construct(
        private Item $item
    ) {
    }

    final public function endDay(): void
    {
        $this->updateDailyQuality();
        $this->item->sellIn--;
        if ($this->item->sellIn < 0) {
            $this->adjustExpiredQuality();
        }
    }

    abstract protected function updateDailyQuality(): void;

    abstract protected function adjustExpiredQuality(): void;

    protected function daysLeft(): int
    {
        return $this->item->sellIn;
    }

    /**
     * Never goes above 50; an item already above 50 is left as it is.
     */
    protected function increaseQuality(int $amount): void
    {
        if ($this->item->quality < self::MAX_QUALITY) {
            $this->item->quality = min($this->item->quality + $amount, self::MAX_QUALITY);
        }
    }

    /**
     * Never goes below 0; an item already at 0 or below is left as it is.
     */
    protected function decreaseQuality(int $amount): void
    {
        if ($this->item->quality > self::MIN_QUALITY) {
            $this->item->quality = max($this->item->quality - $amount, self::MIN_QUALITY);
        }
    }

    protected function loseAllQuality(): void
    {
        $this->item->quality = self::MIN_QUALITY;
    }
}
