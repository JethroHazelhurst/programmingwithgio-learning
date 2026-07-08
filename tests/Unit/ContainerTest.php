<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Container;
use PHPUnit\Framework\TestCase;

class ContainerTest extends TestCase
{
    private Container $container;

    protected function setUp(): void
    {
        parent::setUp();

        $this->container = new Container();
    }

    /** @test */
    public function itGetsAClassWithNoDependencies()
    {
        $class = new class {
            public function doSomething(): string
            {
                return 'done';
            }
        };

        $this->assertSame($class, $this->container->get($class::class));
    }

    // public function itGetsAClassWithDependencies()
    // {

    // }

    // public function itSetsAManualBinding()
    // {
    
    // }
}