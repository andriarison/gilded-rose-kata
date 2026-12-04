<?php

declare(strict_types=1);

namespace GildedRose;

final class StandardItem extends PerishableItem
{
    private const DAILY_LOSS = 1;

    protected function updateDailyQuality(): void
    {
        $this->decreaseQuality(self::DAILY_LOSS);
    }

    protected function adjustExpiredQuality(): void
    {
        $this->decreaseQuality(self::DAILY_LOSS);
    }
}
