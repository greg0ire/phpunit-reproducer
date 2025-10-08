<?php

namespace Greg0ire\PhpunitReproducer;

interface Child extends Ancestor
{
   public function __invoke();
}
