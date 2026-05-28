<?php

namespace Tests;

use Leyre\ExamenVvs\MenuImplementation;
use PHPUnit\Framework\TestCase;

class MenuImplementationTest extends TestCase
{
    /**
     * @test
     */
    public function testGivenPizzaDishReturnsPriceTen()
    {
        $menu = new MenuImplementation();
        $result = $menu->getPrice('pizza');
        $this->assertEquals(10.00, $result);
    }

    /**
     * @test
     */
    public function testGivenWaterDishReturnsPriceThree(){
        $menu = new MenuImplementation();
        $result = $menu->getPrice('agua');
        $this->assertEquals(3.00, $result);
    }

    /**
     * @test
     */
    public function testGivenWaterDishReturnsPriceTwo(){
        $menu = new MenuImplementation();
        $result = $menu->getPrice('lechuga');
        $this->assertEquals(null, $result);
    }

}
