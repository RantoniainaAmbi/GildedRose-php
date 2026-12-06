<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class BackstagePassesUpdater extends AbstractItemUpdater
{
    public function update(Item $item): void
    {
        if ($item->sellIn <= 0) {
            $item->quality = 0;
            --$item->sellIn;

            return;
        }

        $increase = 1;
        if ($item->sellIn < 11) {
            ++$increase;
        }
        if ($item->sellIn < 6) {
            ++$increase;
        }

        $this->increaseQuality($item, $increase);
        --$item->sellIn;
    }
}
