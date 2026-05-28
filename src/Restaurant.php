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

        if(strcasecmp($instructionAction, 'eliminar')===0) {
            if (!isset($this->dishes[$dish])) {
                return 'El plato seleccionado no existe';
            }
            unset($this->dishes[$dish]);
            if(empty($this->dishes)) {
                return 'La comanda ha sido vaciada';
            }
        }
        elseif(strcasecmp($instructionAction, 'vaciar')===0) {
            $this->dishes = [];
            return 'La comanda ha sido vaciada';
        }
        $totalPrice = 0;
        foreach ($this->dishes as $dishCommand => $quantityCommand) {
            $priceDishCommand = $menu->getPrice($dishCommand);
            $totalPrice += $quantityCommand * $priceDishCommand;
        }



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

        if (isset($this->dishes[$dish])) {
            $this->dishes[$dish] = $this->dishes[$dish] + $quantity;
        } else {
            $this->dishes[$dish] = $quantity;
        }

        $command = [];
        foreach ($this->dishes as $dishCommand => $quantityCommand) {
            $command[] = $dishCommand . ' x' . $quantityCommand;
        }
        $commandString = implode(', ', $command);

        return $commandString . " | Total: " . number_format($totalPrice, 2);
    }

}