<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class AgedBrieUpdater extends AbstractItemUpdater
{
    public function update(Item $item): void
    {
        $this->increaseQuality($item, $item->sellIn <= 0 ? 2 : 1);
        $item->sellIn -= 1;
    }
}
