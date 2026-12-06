<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class ItemUpdaterFactory
{
    public function updaterFor(Item $item): ItemUpdater
    {
        return match ($item->name) {
            'Aged Brie' => new AgedBrieUpdater(),
            'Sulfuras, Hand of Ragnaros' => new SulfurasUpdater(),
            'Backstage passes to a TAFKAL80ETC concert' => new BackstagePassesUpdater(),
            'Conjured Mana Cake' => new ConjuredUpdater(),
            default => new NormalItemUpdater(),
        };
    }
}
