<?php

use PHPUnit\Framework\TestCase;
use Greg0ire\PhpunitReproducer\Child;

class ReproducerTest extends TestCase
{
    public function testExample(): void
    {
        new Child();
    }
}
