<?php

namespace LeanMind\MarsRover;

class Mars
{
    private int $maxX;
    private int $maxY;

    public function __construct(int $maxX, int $maxY)
    {
        $this->maxX = $maxX;
        $this->maxY = $maxY;
    }
}
