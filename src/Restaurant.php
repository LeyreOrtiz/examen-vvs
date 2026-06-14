<?php

namespace Leyre\ExamenVvs;

class Restaurant
{
    private const ACTION_ADD = 'añadir';
    private const ACTION_DELETE = 'eliminar';
    private const ACTION_CLEAR = 'vaciar';
    private const ACTION_BILL = 'cuenta';

    private const MSG_DISH_NOT_IN_MENU = 'El plato seleccionado no existe en el menú';
    private const MSG_DISH_NOT_IN_ORDER = 'El plato seleccionado no existe';
    private const MSG_ORDER_CLEARED = 'La comanda ha sido vaciada';
    private $dishes = [];
    private Menu $menu;
    public function __construct(Menu $menu){
        $this->menu = $menu;
    }
    public function handle(string $instruction): string
    {
        $instructionSplitted = explode(' ', $instruction);
        $instructionAction = $instructionSplitted[0];
        $dish = $instructionSplitted[1] ?? null;
        $quantity = isset($instructionSplitted[2]) ? (int)$instructionSplitted[2] : 1;

        if (strcasecmp($instructionAction, self::ACTION_BILL) === 0){
            return $this->getBill();
        }

        if (strcasecmp($instructionAction, self::ACTION_DELETE) === 0){
            return $this->deleteDish($dish);
        }
        elseif (strcasecmp($instructionAction, self::ACTION_CLEAR) === 0){
           return $this->clearOrder();
        }
        return $this->addDish($dish, $quantity);
    }

    private function addDish(string $dish, int $quantity): string
    {
        $price = $this->menu->getPrice($dish);
        if ($price === null) {
            return self::MSG_DISH_NOT_IN_MENU;
        }

        if (isset($this->dishes[$dish])) {
            $this->dishes[$dish] = $this->dishes[$dish] + $quantity;
        } else {
            $this->dishes[$dish] = $quantity;
        }

        $command = [];
        $totalPrice = 0;
        ksort($this->dishes);
        foreach ($this->dishes as $dishCommand => $quantityCommand) {
            $command[] = $dishCommand . ' x' . $quantityCommand;
            $totalPrice += $quantityCommand * $this->menu->getPrice($dishCommand);
        }

        return implode(', ', $command) . ' | Total: ' . number_format($totalPrice, 2);
    }
    private function deleteDish(string $dish): string {
        if (!isset($this->dishes[$dish])) {
            return self::MSG_DISH_NOT_IN_ORDER;
        }
        unset($this->dishes[$dish]);
        if(empty($this->dishes)) {
            return self::MSG_ORDER_CLEARED;
        }
        ksort($this->dishes);
        $command = [];
        foreach ($this->dishes as $dishCommand => $quantityCommand) {
            $command[] = $dishCommand . ' x' . $quantityCommand;
        }
        return implode(', ', $command);
    }
    private function clearOrder(): string {
        $this->dishes = [];
        return self::MSG_ORDER_CLEARED;
    }
    private function getBill(): string {
        $totalPrice = 0;
        foreach($this->dishes as $dishCommand => $quantityCommand){
            $totalPrice += $quantityCommand * $this->menu->getPrice($dishCommand);
        }
        return 'Total: ' . number_format($totalPrice, 2);
    }

}