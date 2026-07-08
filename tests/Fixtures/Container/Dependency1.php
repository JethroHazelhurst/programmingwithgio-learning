<?php

declare(strict_types=1);

namespace Tests\Fixtures\Container;

class Dependency1 implements Dependency1Interface
{
    public function test(): bool
    {
        return true;
    }
}