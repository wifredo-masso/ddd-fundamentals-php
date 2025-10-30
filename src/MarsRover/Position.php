<?php

namespace LeanMind\MarsRover;

class Position
{
    private int $x;
    private int $y;
    private string $direction;

    public function __construct(int $x, int $y, string $direction)
    {
        $this->x = $x;
        $this->y = $y;
        $this->direction = $direction;
    }

    public function moveLeft() {

        $newDirection = $this->direction;

        switch($this->direction) {
            case 'N':
                $newDirection = 'W';
                break;
            case 'W':
                $newDirection = 'S';
                break;
            case 'S':
                $newDirection = 'E';
                break;
            case 'E':
                $newDirection = 'N';
                break;
            default:
                break;
        }

        return new Position($this->x, $this->y, $newDirection);
    }

    public function moveForward() {
        $newX = $this->x;
        $newY = $this->y;

        switch($this->direction) {
            case 'N':
                $newY += 1;
                break;
            case 'E':
                $newX += 1;
                break;
            case 'S':
                $newY -= 1;
                break;
            case 'W':
                $newX -= 1;
                break;
            default:
                break;
        }

        return new Position($newX, $newY, $this->direction);
    }
}
