<?php

namespace Tests;

use Leyre\ExamenVvs\Menu;
use Leyre\ExamenVvs\Restaurant;
use PHPUnit\Framework\TestCase;

class RestaurantTest extends TestCase
{

    /**
     * @test
     */
    public function testGivenAnInstructionWithANotExistDishReturnsADescriptivePhrase(){
        // Arrange
        $menu = new FakeMenu(['hamburguesa' => null]);
        $restaurant = new Restaurant($menu);

        // Act
        $result = $restaurant->handle('añadir hamburguesa');

        // Assert
        $this->assertEquals('El plato seleccionado no existe en el menú', $result);
    }

    /**
     * @test
     */
    public function testGivenAddInstructionWithAnExistDishReturnsTheDishWithItPrice()
    {
        // Arrange
        $menu = new FakeMenu(['pizza' => 10.0]);
        $restaurant = new Restaurant($menu);

        // Act
        $result = $restaurant->handle('añadir pizza');

        // Assert
        $this->assertEquals('pizza x1 | Total: 10.00', $result);
    }

    /**
     * @test
     */
    public function testGivenAddInstructionWithTwoDishesReturnsTheDishWithTheTotalPrice()
    {
        // Arrange
        $menu = new FakeMenu(['pizza' => 10.0]);
        $restaurant = new Restaurant($menu);

        // Act
        $result = $restaurant->handle('añadir pizza 2');

        // Assert
        $this->assertEquals('pizza x2 | Total: 20.00', $result);
    }

    /**
     * @test
     */
    public function testGivenSequentialAddInstructionsWithTwoDishesReturnsTheDishesWithTheTotalPrice()
    {
        // Arrange
        $menu = new FakeMenu(['pizza' => 10.0]);
        $restaurant = new Restaurant($menu);

        // Act
        $restaurant->handle('añadir pizza 2');
        $result = $restaurant->handle('añadir pizza');

        // Assert
        $this->assertEquals('pizza x3 | Total: 30.00', $result);
    }

    /**
     * @test
     */
    public function testGivenDeleteInstructionWithAnNotExistDishReturnsADesciptivePhrase()
    {
        // Arrange
        $menu = new FakeMenu(['pizza' => 10.0, 'agua' => 3.00]);
        $restaurant = new Restaurant($menu);

        // Act
        $restaurant->handle('añadir agua 2');
        $result = $restaurant->handle('eliminar pizza');

        // Assert
        $this->assertEquals('El plato seleccionado no existe', $result);
    }

    /**
     * @test
     */
    public function testGivenDeleteInstructionWithTheOnlyDishInTheListReturnsThatTheListIsEmpty()
    {
        // Arrange
        $menu = new FakeMenu(['pizza' => 10.0, 'agua' => 3.00]);
        $restaurant = new Restaurant($menu);

        // Act
        $restaurant->handle('añadir agua 2');
        $result = $restaurant->handle('eliminar agua');

        // Assert
        $this->assertEquals('La comanda ha sido vaciada', $result);
    }
    /**
     * @test
     */
    public function testGivenTwoAddInstructionsWithDifferentDishesReturnsThatDishesWithTheTotalPrice()
    {
        // Arrange
        $menu = new FakeMenu(['pizza' => 10.0, 'agua' => 3.00]);
        $restaurant = new Restaurant($menu);

        // Act
        $restaurant->handle('añadir agua 2');
        $result = $restaurant->handle('añadir pizza 3');

        // Assert
        $this->assertEquals('agua x2, pizza x3 | Total: 36.00', $result);
    }

    /**
     * @test
     */
    public function testGivenEmptyInstructionReturnsDescriptivePhrase()
    {
        // Arrange
        $menu = new FakeMenu(['pizza' => 10.0, 'agua' => 3.00]);
        $restaurant = new Restaurant($menu);

        // Act
        $restaurant->handle('añadir agua 2');
        $restaurant->handle('añadir pizza');
        $result = $restaurant->handle('vaciar');

        // Assert
        $this->assertEquals('La comanda ha sido vaciada', $result);
    }
    /**
     * @test
     */
    public function testGivenSumInstructionReturnsTheTotalPrice()
    {
        // Arrange
        $menu = new FakeMenu(['pizza' => 10.0, 'agua' => 3.00]);
        $restaurant = new Restaurant($menu);

        // Act
        $restaurant->handle('añadir agua 2');
        $restaurant->handle('añadir pizza 3');
        $result = $restaurant->handle('cuenta');

        // Assert
        $this->assertEquals('Total: 36.00', $result);
    }


}
