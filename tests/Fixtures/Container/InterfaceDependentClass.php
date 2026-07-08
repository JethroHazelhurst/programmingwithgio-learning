<?php

declare(strict_types=1);

namespace Tests\Fixtures\Container;

class InterfaceDependentClass
{
    public function __construct(
        public Dependency1Interface $dependency1,
        public Dependency2 $dependency2,
        public Dependency3 $dependency3
    ) {
    }
}