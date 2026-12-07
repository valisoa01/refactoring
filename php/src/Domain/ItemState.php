<?php

declare(strict_types=1);

namespace GildedRose\Domain;

final class ItemState
{
    public function __construct(
        private string $name,
        private int $sellIn,
        private int $quality
    ) {
    }

    public function name(): string
    {
        return $this->name;
    }

    public function sellIn(): int
    {
        return $this->sellIn;
    }

    public function quality(): int
    {
        return $this->quality;
    }

    public function withSellIn(int $sellIn): self
    {
        return new self($this->name, $sellIn, $this->quality);
    }

    public function withQuality(int $quality): self
    {
        return new self($this->name, $this->sellIn, $quality);
    }

    public function hasExpired(): bool
    {
        return $this->sellIn < 0;
    }
}
