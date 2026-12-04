<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Degrades twice as fast as a standard item.
 */
final class ConjuredItem extends PerishableItem
{
    private const DAILY_LOSS = 2;

    protected function updateDailyQuality(): void
    {
        $this->decreaseQuality(self::DAILY_LOSS);
    }

    protected function adjustExpiredQuality(): void
    {
        $this->decreaseQuality(self::DAILY_LOSS);
    }
}
