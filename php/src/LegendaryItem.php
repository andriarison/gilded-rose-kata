<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Never has to be sold and never loses quality.
 */
final class LegendaryItem implements StockItem
{
    public function endDay(): void
    {
    }
}
