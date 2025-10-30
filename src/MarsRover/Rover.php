<?php

namespace LeanMind\MarsRover;

class Rover {
    private Position $position;

    public function __construct(Position $initialPosition)
    {
        $this->position = $initialPosition;
    }

    public function executeCommand(string $command)
    {
        // TODO: Extract command in a dedicated class
        foreach (str_split($command) as $instruction) {
            if (in_array($instruction, ['L', 'M', 'R'])) {
                $this->changePosition($instruction);
            }
        }

        return $this->position;
    }

    private function changePosition(string $instruction)
    {
        switch($instruction) {
            case 'L':
                $this->position = $this->position->moveLeft();
                break;
            case 'R':
                $this->position = $this->position->moveRight();
                break;
            case 'M':
                $this->position = $this->position->moveForward();
                break;
            default:
                break; 
        }              
    }
}