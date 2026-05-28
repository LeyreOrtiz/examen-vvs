<?php

namespace Leyre\ExamenVvs;

class MenuImplementation implements Menu
{

    public function getPrice(string $dish): ?float
    {
        if($dish === 'pizza'){
            return 10.00;
        }
        elseif($dish === 'agua'){
            return 3.00;
        }

        return 0.00;
    }
}