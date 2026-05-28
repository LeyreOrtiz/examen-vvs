<?php

namespace Leyre\ExamenVvs;
interface Menu
{
    public function getPrice(string $dish): ?float;
}