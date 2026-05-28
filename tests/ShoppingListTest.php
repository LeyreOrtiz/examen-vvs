<?php

namespace Tests;

use Leyre\ExamenVvs\ShoppingList;
use PHPUnit\Framework\TestCase;

class ShoppingListTest extends TestCase
{
    /**
     * @test
     */
    public function testGivenAddInstructionWithoutQuantityReturnsProductWithOne()
    {
        $shopping = new ShoppingList();
        $result = $shopping->handle('añadir pan');
        $this->assertEquals('pan x1', $result);
    }

    /**
     * @test
     */
    public function testGivenAddInstructionWithQuantityEqualTwoReturnsProductWithTwo(){
        $shopping = new ShoppingList();
        $result = $shopping->handle('añadir pan 2');
        $this->assertEquals('pan x2', $result);
    }

    /**
     * @test
     */
    public function givenAddInstructionWithExistingProductReturnsProductAcumulateQuantity(){
        $shopping = new ShoppingList();
        $shopping->handle('añadir pan');
        $result = $shopping->handle('añadir pan 2');
        $this->assertEquals('pan x3', $result);

    }

    /**
     * @test
     */
    public function givenTwoAddInstructionsWithTwoDifferentProductsReturnsTwoProductsWithTheirQuantity(){
        $shopping = new ShoppingList();
        $shopping->handle('añadir leche 2');
        $result = $shopping->handle('añadir pan 4');
        $this->assertEquals('leche x2, pan x4', $result);
    }

    /**
     * @test
     */
    public function givenAddInstructionsWithThreeDifferentProductsUnorderedReturnsProductsOrdered(){
        $shopping = new ShoppingList();
        $shopping->handle('añadir pan 3');
        $shopping->handle('añadir jamon');
        $result = $shopping->handle('añadir leche 2');
        $this->assertEquals('jamon x1, leche x2, pan x3', $result);

    }

    /**
     * @test
     */
    public function givenEmptyInstructionReturnsEmptyProducts(){
        $shopping = new ShoppingList();
        $shopping->handle('añadir pan');
        $shopping->handle('añadir leche 5');
        $result = $shopping->handle('vaciar');
        $this->assertEquals('', $result);
    }

    /**
     * @test
     */
    public function givenDeleteInstructionWithAnExistProductReturnsListWithoutThatProduct(){
        $shopping = new ShoppingList();
        $shopping->handle('añadir agua 9');
        $shopping->handle('añadir pan');
        $shopping->handle('añadir leche 5');
        $result = $shopping->handle('eliminar leche');
        $this->assertEquals('agua x9, pan x1', $result);
    }

    /**
     * @test
     */
    public function givenDeleteInstructionWithNotExistProductReturnsMessage(){
        $shopping = new ShoppingList();
        $shopping->handle('añadir agua 9');
        $shopping->handle('añadir pan');
        $shopping->handle('añadir jamon 5');
        $result = $shopping->handle('eliminar leche');
        $this->assertEquals('El producto seleccionado no existe', $result);
    }

    /**
     * @test
     */
    public function givenEmptyInstructionReturnsEmptyProductAndGivenAddInstructionReturnsOnlyTheAddedProduct()
    {
        $shopping = new ShoppingList();
        $shopping->handle('añadir pan');
        $shopping->handle('añadir agua 4');
        $shopping->handle('vaciar');

        $result = $shopping->handle('añadir leche 2');
        $this->assertEquals('leche x2', $result);
    }
}
