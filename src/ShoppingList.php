<?php

namespace Leyre\ExamenVvs;

class ShoppingList
{
    private $products = [];

    public function handle(string $instruction): string
    {
        $instructionSplit = explode(' ', $instruction);
        $action = $instructionSplit[0];
        if (strcasecmp($action, 'vaciar') === 0) {
            return $this->removeProducts();
        }
        $product = strtolower($instructionSplit[1]);
        if (strcasecmp($action, 'eliminar') === 0) {
            if (!$this->removeProduct($product)) {
                return 'El producto seleccionado no existe';
            }
        } else {
            if (count($instructionSplit) < 3) {
                $quantity = 1;
            } else {
                $quantity = $instructionSplit[2];
            }
            $this->addProduct($product, $quantity);
        }

        ksort($this->products);
        $list = [];

        foreach ($this->products as $product => $quantity) {
            $list[] = $product . ' x' . $quantity;
        }
        return implode(', ', $list);
    }

    private function addProduct(string $product, int $quantity)
    {
        if (isset($this->products[$product])) {
            $this->products[$product] = $this->products[$product] + $quantity;
        } else {
            $this->products[$product] = $quantity;
        }
    }

    private function removeProduct(string $product): bool
    {
        if (isset($this->products[$product])) {
            unset($this->products[$product]);
            return true;
        }
        return false;
    }

    private function removeProducts(): string
    {
        $this->products = [];
        return '';
    }
}