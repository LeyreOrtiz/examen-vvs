<?php

namespace Tests;

use Leyre\ExamenVvs\Restaurant;
use PHPUnit\Framework\TestCase;

class RestaurantTest extends TestCase
{
    /**
     * @test
     */
    public function testGivenAnInstructionWithANotExistDishReturnsADescriptivePhrase(){
        $restaurant = new Restaurant();
        $result = $restaurant->handle('añadir hamburguesa');
        $this->assertEquals('El plato seleccionado no existe en el menú', $result);
    }

    /**
     * @test
     */
    public function testGivenAddInstructionWithAnExistDishReturnsTheDishWithItPrice()
    {
        $restaurant = new Restaurant();
        $result = $restaurant->handle('añadir pizza');
        $this->assertEquals('pizza x1 | Total: 10.00', $result);
    }

    /**
     * @test
     */
    public function testGivenAddInstructionWithTwoDishesReturnsTheDishWithTheTotalPrice()
    {
        $restaurant = new Restaurant();
        $result = $restaurant->handle('añadir pizza 2');
        $this->assertEquals('pizza x2 | Total: 20.00', $result);
    }

    /**
     * @test
     */
    public function testGivenSequentialAddInstructionsWithTwoDishesReturnsTheDishesWithTheTotalPrice()
    {
        $restaurant = new Restaurant();
        $restaurant->handle('añadir pizza');
        $result = $restaurant->handle('añadir pizza 3');
        $this->assertEquals('pizza x4 | Total: 40.00', $result);
    }

}
