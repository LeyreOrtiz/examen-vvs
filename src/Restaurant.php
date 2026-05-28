<?php

namespace Leyre\ExamenVvs;

class Restaurant
{
    public function handle(string $instruction): string
    {
        $menu = new MenuImplementation();
        $instructionSplitted = explode(' ', $instruction);
        $instructionAction = $instructionSplitted[0];
        $dish = $instructionSplitted[1];
        $price = $menu->getPrice($dish);
        if($price === null){
            return 'El plato seleccionado no existe en el menú';
        }
        return $dish . " x1 | Total: " . number_format($price, 2);
    }

}