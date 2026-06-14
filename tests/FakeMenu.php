<?php

namespace Tests;

use Leyre\ExamenVvs\Menu;

class FakeMenu implements Menu
{
    private array $prices;

    public function __construct(array $prices)
    {
        $this->prices = $prices;
    }

    public function getPrice(string $dish): ?float
    {
        if (isset($this->prices[strtolower($dish)])) {
            return $this->prices[strtolower($dish)];
        } else {
            return null;
        }
    }

}