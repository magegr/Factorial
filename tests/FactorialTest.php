<?php

use PHPUnit\Framework\TestCase;
use App\Factorial;
class FactorialTest extends TestCase
{
    public function testCalcularFactorial(){
        $numero = new Factorial();
        $this->assertEquals(120 , $numero->calcularFactorial(5));
    }
}