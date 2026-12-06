<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class ConjuredUpdater extends AbstractItemUpdater
{
    public function update(Item $item): void
    {
        $this->decreaseQuality($item, $item->sellIn <= 0 ? 4 : 2);
        $item->sellIn -= 1;
    }
}
