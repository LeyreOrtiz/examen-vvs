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
        $restaurant->handle('añadir pizza 2');
        $result = $restaurant->handle('añadir pizza');
        $this->assertEquals('pizza x3 | Total: 30.00', $result);
    }

    /**
     * @test
     */
    public function testGivenDeleteInstructionWithAnNotExistDishReturnsADesciptivePhrase()
    {
        $restaurant = new Restaurant();
        $restaurant->handle('añadir agua 2');
        $result = $restaurant->handle('eliminar pizza');
        $this->assertEquals('El plato seleccionado no existe', $result);
    }

    /**
     * @test
     */
    public function testGivenDeleteInstructionWithTheOnlyDishInTheListReturnsThatTheListIsEmpty(){
        $restaurant = new Restaurant();
        $restaurant->handle('añadir agua 2');
        $result = $restaurant->handle('eliminar agua');
        $this->assertEquals('La comanda ha sido vaciada', $result);
    }
    /**
     * @test
     */
    public function testGivenTwoAddInstructionsWithDifferentDishesReturnsThatDishesWithTheTotalPrice()
    {
        $restaurant = new Restaurant();
        $restaurant->handle('añadir agua 2');
        $result = $restaurant->handle('añadir pizza 3');
        $this->assertEquals('agua x2, pizza x3 | Total: 36.00', $result);
    }

    /**
     * @test
     */
   /* public function testGivenDeleteInstructionWithAnExistDishReturnsTheCommandWithoutThatDish(){
        $restaurant = new Restaurant();
        $restaurant->handle('añadir agua 2');
        $restaurant->handle('añadir pizza');
        $result = $restaurant->handle('eliminar pizza');
        $this->assertEquals('agua x2 | Total: 6.00', $result);
    }*/

    /**
     * @test
     */
    public function testGivenEmptyInstructionReturnsDescriptivePhrase(){
        $restaurant = new Restaurant();
        $restaurant->handle('añadir agua 2');
        $restaurant->handle('añadir pizza');
        $result = $restaurant->handle('vaciar');
        $this->assertEquals('La comanda ha sido vaciada', $result);
    }


}
