<?php

declare(strict_types=1);

namespace Tests\Fixtures\Container;

class MissingTypeHintClass
{
    public function __construct(
        public $dependency1,
        public Dependency2 $dependency2,
        public Dependency3 $dependency3
    ) {
    }
}