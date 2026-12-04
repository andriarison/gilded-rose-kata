<?php

declare(strict_types=1);

namespace GildedRose;

class StandardItem extends PerishableItem
{
    protected function dailyLoss(): int
    {
        return 1;
    }

    final protected function updateDailyQuality(): void
    {
        $this->decreaseQuality($this->dailyLoss());
    }

    final protected function adjustExpiredQuality(): void
    {
        $this->decreaseQuality($this->dailyLoss());
    }
}
