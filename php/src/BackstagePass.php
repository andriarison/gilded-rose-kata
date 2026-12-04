<?php

declare(strict_types=1);

namespace GildedRose;

final class BackstagePass extends PerishableItem
{
    private const FIRST_BONUS_DAYS = 10;

    private const SECOND_BONUS_DAYS = 5;

    protected function updateDailyQuality(): void
    {
        $this->increaseQuality($this->dailyGain());
    }

    protected function adjustExpiredQuality(): void
    {
        $this->loseAllQuality();
    }

    private function dailyGain(): int
    {
        if ($this->daysLeft() <= self::SECOND_BONUS_DAYS) {
            return 3;
        }
        if ($this->daysLeft() <= self::FIRST_BONUS_DAYS) {
            return 2;
        }

        return 1;
    }
}
