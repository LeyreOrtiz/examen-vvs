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

    public function ()
    {

    }

}
