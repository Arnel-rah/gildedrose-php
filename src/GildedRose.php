<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const MIN_QUALITY = 0;
    private const MAX_QUALITY = 50;
    private const QUALITY_STEP = 1;
    private const SELL_IN_STEP = 1;
    private const AGED_BRIE = 'Aged Brie';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
    private const CONJURED_PREFIX = 'Conjured';
    private const EXPIRED_SELL_IN = 0;
    private const BACKSTAGE_PASS_DOUBLE_QUALITY_THRESHOLD = 10;
    private const BACKSTAGE_PASS_TRIPLE_QUALITY_THRESHOLD = 5;
    private const CONJURED_QUALITY_DEGRADATION_MULTIPLIER = 2;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updateQualityBeforeExpiration($item);
            $this->decreaseSellIn($item);

            if ($item->sellIn < self::EXPIRED_SELL_IN) {
                $this->updateQualityAfterExpiration($item);
            }
        }
    }

    private function updateQualityBeforeExpiration(Item $item): void
    {
        switch ($item->name) {
            case self::AGED_BRIE:
                $this->increaseQuality($item);
                return;
            case self::BACKSTAGE_PASSES:
                $this->updateBackstagePassQuality($item);
                return;
            default:
                $this->decreaseQuality($item);
        }
    }

    private function updateBackstagePassQuality(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn <= self::BACKSTAGE_PASS_DOUBLE_QUALITY_THRESHOLD) {
            $this->increaseQuality($item);
        }
        if ($item->sellIn <= self::BACKSTAGE_PASS_TRIPLE_QUALITY_THRESHOLD) {
            $this->increaseQuality($item);
        }
    }

    private function decreaseSellIn(Item $item): void
    {
        if (!$this->isSulfuras($item)) {
            $item->sellIn = $item->sellIn - self::SELL_IN_STEP;
        }
    }

    private function updateQualityAfterExpiration(Item $item): void
    {
        switch ($item->name) {
            case self::AGED_BRIE:
                $this->increaseQuality($item);
                return;
            case self::BACKSTAGE_PASSES:
                $item->quality = self::MIN_QUALITY;
                return;
            default:
                $this->decreaseQuality($item);
        }
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + self::QUALITY_STEP;
        }
    }

    private function decreaseQuality(Item $item): void
    {
        if ($item->quality <= self::MIN_QUALITY or $this->isSulfuras($item)) {
            return;
        }

        $qualityLoss = self::QUALITY_STEP;
        if ($this->isConjured($item)) {
            $qualityLoss *= self::CONJURED_QUALITY_DEGRADATION_MULTIPLIER;
        }

        $item->quality = max(self::MIN_QUALITY, $item->quality - $qualityLoss);
    }

    private function isSulfuras(Item $item): bool
    {
        return $item->name === self::SULFURAS;
    }

    private function isConjured(Item $item): bool
    {
        return str_starts_with($item->name, self::CONJURED_PREFIX);
    }
}
