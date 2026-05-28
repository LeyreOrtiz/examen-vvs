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
        if($menu->getPrice($dish) === null){
            return 'El plato seleccionado no existe en el menú';
        }
        return $instruction;
    }

}