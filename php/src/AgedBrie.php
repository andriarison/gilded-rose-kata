<?php

declare(strict_types=1);

namespace GildedRose;

final class AgedBrie extends PerishableItem
{
    private const DAILY_GAIN = 1;

    protected function updateDailyQuality(): void
    {
        $this->increaseQuality(self::DAILY_GAIN);
    }

    protected function adjustExpiredQuality(): void
    {
        $this->increaseQuality(self::DAILY_GAIN);
    }
}
