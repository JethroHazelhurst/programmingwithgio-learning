<?php

declare(strict_types=1);

namespace App;

use App\Exceptions\Container\ContainerException;
use Psr\Container\ContainerInterface;

class Container implements ContainerInterface
{
    private array $entries = [];

    // $id would be "App\Services\InvoiceService"
    public function get(string $id)
    {
        if ($this->has($id)) {
            $entry = $this->entries[$id];

            if (is_callable($entry)) {
                return $entry($this);
            }

            $id = $entry;
        }

        // If no explicite binding try autowiring
        return $this->resolve($id);
    }

    public function has(string $id): bool
    {
        return isset($this->entries[$id]);
    }

    // here callable is an anonymous closure
    public function set(string $id, callable|string $concrete)
    {
        $this->entries[$id] = $concrete;
    }

    public function resolve(string $id)
    {
        // echo $id . '<br>';

        // 1. Inspect the class that we are trying to get from the container
        $reflectionClass = new \ReflectionClass($id);

        if (! $reflectionClass->isInstantiable()) {
            throw new ContainerException('Class "' . $id . '" is not instantiable');
        }

        // 2. Inspect the constructor of the class
        $constructor = $reflectionClass->getConstructor();

        if (! $constructor) {
            // echo "here - $id <br>";
            return new $id;
        }

        // 3. Inspect the constructor parameters (dependencies)
        $parameters = $constructor->getParameters();

        if (! $parameters) {
            return new $id;
        }

        // echo '<h2>Parameters:</h2><br>';
        // echo "<pre>";
        // var_dump($parameters);
        // echo "</pre>";

        // echo "<pre>";
        // var_dump($parameters[0]->getName());
        // var_dump($parameters[0]->getType());
        // var_dump($parameters[0]->getType()->isBuiltin());
        // var_dump($parameters[1]->getName());
        // var_dump($parameters[1]->getType());
        // var_dump($parameters[1]->getType()->isBuiltin());
        // var_dump($parameters[1]->getType());
        // var_dump($parameters[2]->getName());
        // var_dump($parameters[2]->getType()->isBuiltin());
        // echo "</pre>";
    
        // 4. If the constructor parameter is a class then try to resolve that class using the container
        $dependencies = array_map(
            function(\ReflectionParameter $param) use ($id) {
                $name = $param->getName();
                $type = $param->getType();

                // var_dump($type->getName());

                if (! $type) {
                    throw new ContainerException(
                        'Failed to resolve class "' . $id . '" because param "' . $name . '" is missing a type hint'
                    );
                }

                if ($type instanceof \ReflectionUnionType) {
                    throw new ContainerException(
                        'Failed to resolve class "' . $id . '" because of union type for param "' . $name . '"'
                    );
                }

                if ($type instanceof \ReflectionNamedType && ! $type->isBuiltin()) {
                    return $this->get($type->getName());
                }

                throw new ContainerException(
                    'Failed to resolve class "' . $id . '" because of invalid param "' . $name . '"'
                );

            },
            $parameters
        );

        // echo '<h2>Dependencies:</h2><br>';
        // echo "<pre>";
        // var_dump($dependencies);
        // echo "</pre>";

        return $reflectionClass->newInstanceArgs($dependencies);
    }
}