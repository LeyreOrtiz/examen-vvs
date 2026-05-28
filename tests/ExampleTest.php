<?php

namespace Tests;

use Leyre\ExamenVvs\Example;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    /**
     * @test
     */
    public function testGivenNothingReturnsHolaMundo(): void
    {
        // 1. Arrange
        $ejemplo = new Example();

        // 2. Act
        $resultado = $ejemplo->decirHola();

        // 3. Assert
        $this->assertEquals("hola mundo", $resultado);
    }
}
