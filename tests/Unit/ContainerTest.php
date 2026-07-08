<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Container;
use App\Exceptions\Container\ContainerException;
use PHPUnit\Framework\TestCase;
use Tests\Fixtures\Container\BuiltInParametersClass;
use Tests\Fixtures\Container\ConcreteDependentClass;
use Tests\Fixtures\Container\Dependency1;
use Tests\Fixtures\Container\Dependency1Interface;
use Tests\Fixtures\Container\Dependency2;
use Tests\Fixtures\Container\Dependency3;
use Tests\Fixtures\Container\InterfaceDependentClass;
use Tests\Fixtures\Container\MissingTypeHintClass;
use Tests\Fixtures\Container\NonDependentClass;
use Tests\Fixtures\Container\UnionTypeHintClass;

class ContainerTest extends TestCase
{
    private Container $container;

    protected function setUp(): void
    {
        parent::setUp();

        $this->container = new Container();
    }

    /** @test */
    public function itGetsAClassWithNoDependencies(): void
    {
        $resolved = $this->container->get(NonDependentClass::class);

        $this->assertInstanceOf(NonDependentClass::class, $resolved);
    }

    /** @test */
    public function itGetsAClassWithConcreteDependencies(): void
    {
        $resolved = $this->container->get(ConcreteDependentClass::class);

        $this->assertInstanceOf(ConcreteDependentClass::class, $resolved);
        $this->assertInstanceOf(Dependency1::class, $resolved->dependency1);
        $this->assertInstanceOf(Dependency2::class, $resolved->dependency2);
        $this->assertInstanceOf(Dependency3::class, $resolved->dependency3);
    }

    /** @test */
    public function itResolvesAClassWithAnInterfaceDependencyWhenABindingExists(): void
    {
        $this->container->set(Dependency1Interface::class, Dependency1::class);

        $resolved = $this->container->get(InterfaceDependentClass::class);
 
        $this->assertInstanceOf(InterfaceDependentClass::class, $resolved);
        $this->assertInstanceOf(Dependency1::class, $resolved->dependency1);
        $this->assertInstanceOf(Dependency1Interface::class, $resolved->dependency1);
        $this->assertInstanceOf(Dependency2::class, $resolved->dependency2);
        $this->assertInstanceOf(Dependency3::class, $resolved->dependency3);
    }

    /** @test */
    public function itHasADependencyBinding(): void
    {
        $this->assertFalse($this->container->has(Dependency1Interface::class));

        $this->container->set(Dependency1Interface::class, Dependency1::class);

        $this->assertTrue($this->container->has(Dependency1Interface::class));
    }

    /** @test */
    public function itSetsAStringDependencyBinding(): void
    {
        $this->container->set(Dependency1Interface::class, Dependency1::class);

        $resolved = $this->container->get(Dependency1Interface::class);

        $this->assertInstanceOf(Dependency1::class, $resolved);
        $this->assertInstanceOf(Dependency1Interface::class, $resolved);
    }

    /** @test */
    public function itSetsACallableDependencyBinding(): void
    {
        $this->container->set(Dependency1Interface::class, function() {
            return new Dependency1();
        });

        $resolved = $this->container->get(Dependency1Interface::class);

        $this->assertInstanceOf(Dependency1::class, $resolved);
    }

    /** @test */
    public function itResolvesADependencyBinding(): void
    {
        $this->container->set(Dependency1Interface::class, Dependency1::class);

        $resolved = $this->container->get(Dependency1Interface::class);

        $this->assertInstanceOf(Dependency1::class, $resolved);
    }

    /** @test */
    public function itThrowsAnExceptionIfTryingToResolveAnUnboundInterface(): void
    {
        $this->expectException(ContainerException::class);

        $resolved = $this->container->get(Dependency1Interface::class);
    }

    /** @test */
    public function itThrowsAnExceptionIfMissingTypeHint(): void
    {
        $this->expectException(ContainerException::class);

        $this->container->get(MissingTypeHintClass::class);
    }

    /** @test */
    public function itThrowsAnExceptionIfTypeHintIsUnionType(): void
    {
        $this->expectException(ContainerException::class);

        $this->container->get(UnionTypeHintClass::class);
    }

    /** @test */
    public function itThrowsAnExceptionIfParametersAreInvalid(): void
    {
        $this->expectException(ContainerException::class);

        $this->container->get(BuiltInParametersClass::class);
    }

    /** @test */
    public function itThrowsAnExceptionIfClassDoesNotExist(): void
    {
        $this->expectException(\ReflectionException::class);

        $this->container->get('Some\\Class\\That\\Does\\Not\\Exist');
    }
}