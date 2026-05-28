<?php

namespace Tests;

use Leyre\ExamenVvs\Restaurant;
use PHPUnit\Framework\TestCase;

class RestaurantTest extends TestCase
{
    /**
     * @test
     */
    public function testGivenAnInstructionReturnsThatInstruction()
    {
        $restaurant = new Restaurant();
        $result = $restaurant->handle('añadir pizza');
        $this->assertEquals('añadir pizza', $result);
    }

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

}
