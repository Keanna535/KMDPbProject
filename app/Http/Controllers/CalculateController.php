<?php

namespace App\Http\Controllers;

class CalculateController extends Controller
{
    public int $n1 = 5;

    public int $n2 = 3;

    public function add(): string
    {
        return 'The sum of '.$this->n1.' and '.$this->n2.' is '.($this->n1 + $this->n2);
    }

    public function subtract(): string
    {
        return 'The difference of '.$this->n1.' and '.$this->n2.' is '.($this->n1 - $this->n2);
    }

    public function multiply(): string
    {
        return 'The product of '.$this->n1.' and '.$this->n2.' is '.($this->n1 * $this->n2);
    }

    public function divide(): string
    {
        return 'The quotient of '.$this->n1.' and '.$this->n2.' is '.($this->n1 / $this->n2);
    }

    public function modulo(): string
    {
        return 'The remainder of '.$this->n1.' and '.$this->n2.' is '.($this->n1 % $this->n2);
    }
}
