<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * What the inn does with an item at the end of the day.
 * It wraps Item, which must not be changed.
 */
interface StockItem
{
    public function endDay(): void;
}
