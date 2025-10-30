<?php

namespace LeanMind\Tests\MarsRover;

use LeanMind\MarsRover\Rover;
use LeanMind\MarsRover\Position;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class RoverTest extends TestCase
{
    #[Test] public function should_execute_command()
    {
        $initialPosition = new Position(1, 2, 'N');
        $rover = new Rover($initialPosition);
        $command = 'LMLMLMLMM';

        $position = $rover->executeCommand($command);

        $this->assertEquals(new Position(1, 3, 'N'), $position);
    }
}
