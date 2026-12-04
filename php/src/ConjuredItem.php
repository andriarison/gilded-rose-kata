<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Degrades twice as fast as a standard item.
 */
final class ConjuredItem extends StandardItem
{
    protected function dailyLoss(): int
    {
        return 2 * parent::dailyLoss();
    }
}
