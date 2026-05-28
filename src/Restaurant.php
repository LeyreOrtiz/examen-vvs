<?php

namespace Leyre\ExamenVvs;

class Restaurant
{
    private $dishes = [];
    public function handle(string $instruction): string
    {
        $menu = new MenuImplementation();
        $instructionSplitted = explode(' ', $instruction);
        $instructionAction = $instructionSplitted[0];
        $dish = $instructionSplitted[1];
        if(count($instructionSplitted) > 2){
            $quantity = (int)$instructionSplitted[2];
        }
        else{
            $quantity = 1;
        }

        $price = $menu->getPrice($dish);
        if($price === null){
            return 'El plato seleccionado no existe en el menú';
        }

        return $dish . " x" . $quantity . " | Total: " . number_format($quantity*$price, 2);
    }

}