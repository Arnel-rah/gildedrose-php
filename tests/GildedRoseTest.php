<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    /**
     * @dataProvider inventoryUpdates
     */
    public function testItUpdatesItemsAccordingToTheRules(
        string $name,
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality
    ): void
    {
        $items = [new Item($name, $sellIn, $quality)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();

        $this->assertSame($expectedSellIn, $items[0]->sellIn);
        $this->assertSame($expectedQuality, $items[0]->quality);
    }

    /**
     * @return array<string, array{string, int, int, int, int}>
     */
    public static function inventoryUpdates(): array
    {
        return [
            'ordinary item loses one quality before expiry' => [
                '+5 Dexterity Vest', 10, 20, 9, 19,
            ],
            'ordinary item loses two quality after expiry' => [
                '+5 Dexterity Vest', 0, 20, -1, 18,
            ],
            'Conjured item loses two quality before expiry' => [
                'Conjured Mana Cake', 3, 6, 2, 4,
            ],
            'Conjured item loses four quality after expiry' => [
                'Conjured Mana Cake', 0, 10, -1, 6,
            ],
            'Conjured item quality does not become negative' => [
                'Conjured Mana Cake', 3, 1, 2, 0,
            ],
            'quality does not become negative' => [
                'Elixir of the Mongoose', 0, 0, -1, 0,
            ],
            'Aged Brie gains one quality before expiry' => [
                'Aged Brie', 2, 0, 1, 1,
            ],
            'Aged Brie gains two quality after expiry' => [
                'Aged Brie', -1, 0, -2, 2,
            ],
            'Aged Brie quality is capped at fifty' => [
                'Aged Brie', 2, 49, 1, 50,
            ],
            'Sulfuras never changes' => [
                'Sulfuras, Hand of Ragnaros', 0, 80, 0, 80,
            ],
            'Backstage pass gains one quality with more than ten days left' => [
                'Backstage passes to a TAFKAL80ETC concert', 11, 20, 10, 21,
            ],
            'Backstage pass gains two quality with ten days left' => [
                'Backstage passes to a TAFKAL80ETC concert', 10, 20, 9, 22,
            ],
            'Backstage pass gains three quality with five days left' => [
                'Backstage passes to a TAFKAL80ETC concert', 5, 20, 4, 23,
            ],
            'Backstage pass quality drops to zero after the concert' => [
                'Backstage passes to a TAFKAL80ETC concert', 0, 20, -1, 0,
            ],
            'Backstage pass quality is capped at fifty' => [
                'Backstage passes to a TAFKAL80ETC concert', 5, 49, 4, 50,
            ],
        ];
    }
}
