<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    /**
     * @dataProvider itemProvider
     */
    public function testUpdateQuality(
        string $name,
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality
    ): void {
        $item = new Item($name, $sellIn, $quality);
        $gildedRose = new GildedRose([$item]);

        $gildedRose->updateQuality();

        $this->assertSame($expectedSellIn, $item->sellIn);
        $this->assertSame($expectedQuality, $item->quality);
    }

    /**
     * @return iterable<string, array{string, int, int, int, int}>
     */
    public static function itemProvider(): iterable
    {
        yield 'normal item degrades' => ['+5 Dexterity Vest', 10, 20, 9, 19];
        yield 'normal item degrades twice at sell date' => ['+5 Dexterity Vest', 0, 20, -1, 18];
        yield 'normal item degrades twice after sell date' => ['+5 Dexterity Vest', -1, 20, -2, 18];
        yield 'normal item quality never becomes negative' => ['+5 Dexterity Vest', 5, 0, 4, 0];

        yield 'aged brie increases in quality' => ['Aged Brie', 2, 0, 1, 1];
        yield 'aged brie increases twice at sell date' => ['Aged Brie', 0, 0, -1, 2];
        yield 'aged brie increases twice after sell date' => ['Aged Brie', -1, 0, -2, 2];
        yield 'aged brie quality is capped at fifty' => ['Aged Brie', 5, 50, 4, 50];
        yield 'aged brie stops at fifty' => ['Aged Brie', 5, 49, 4, 50];

        yield 'backstage passes increase by one when far from concert' => [
            'Backstage passes to a TAFKAL80ETC concert', 15, 20, 14, 21,
        ];
        yield 'backstage passes increase by two at eleven days' => [
            'Backstage passes to a TAFKAL80ETC concert', 11, 20, 10, 21,
        ];
        yield 'backstage passes increase by two at ten days' => [
            'Backstage passes to a TAFKAL80ETC concert', 10, 20, 9, 22,
        ];
        yield 'backstage passes increase by two at six days' => [
            'Backstage passes to a TAFKAL80ETC concert', 6, 20, 5, 22,
        ];
        yield 'backstage passes increase by three at five days' => [
            'Backstage passes to a TAFKAL80ETC concert', 5, 20, 4, 23,
        ];
        yield 'backstage passes are worthless after the concert' => [
            'Backstage passes to a TAFKAL80ETC concert', 0, 20, -1, 0,
        ];
        yield 'backstage passes quality is capped at fifty' => [
            'Backstage passes to a TAFKAL80ETC concert', 10, 49, 9, 50,
        ];

        yield 'sulfuras never changes' => ['Sulfuras, Hand of Ragnaros', 0, 80, 0, 80];
        yield 'sulfuras never changes even with negative sell in' => [
            'Sulfuras, Hand of Ragnaros', -1, 80, -1, 80,
        ];

        yield 'conjured item degrades twice as fast' => ['Conjured Mana Cake', 3, 6, 2, 4];
        yield 'conjured item degrades four times as fast at sell date' => [
            'Conjured Mana Cake', 0, 6, -1, 2,
        ];
        yield 'conjured item degrades four times as fast after sell date' => [
            'Conjured Mana Cake', -1, 10, -2, 6,
        ];
        yield 'conjured item quality never becomes negative' => ['Conjured Mana Cake', 3, 1, 2, 0];
    }
}
