<?php

declare(strict_types=1);

namespace Tests\Fixtures\Container;

class BuiltInParametersClass
{
    public function __construct(
        public string $name
    ) {
    }
}