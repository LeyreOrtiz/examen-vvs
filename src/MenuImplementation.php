<?php

namespace Leyre\ExamenVvs;

class MenuImplementation implements Menu
{

    public function getPrice(string $dish): ?float
    {
        return 0.0;
    }
}