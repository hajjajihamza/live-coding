<?php

namespace App;

use Exception;
use ReflectionClass;

class Container
{
    private array $bindings = [];

    public function bind(string $namespace, object $object): void
    {
        $this->bindings[$namespace] = $object;
    }

    public function has(string $namespace): bool
    {
        return isset($this->bindings[$namespace]);
    }

    public function get(string $namespace): ?object
    {
        if ($this->has($namespace)) {
            return $this->bindings[$namespace];
        }

        return $this->resolve($namespace);
    }

    public function resolve(string $namespace): object
    {
        if (class_exists($namespace)) {
            $reflection = new ReflectionClass($namespace);
            if (!$reflection->isInstantiable()) {
                throw new Exception('machi instace');
            }

            $constructor = $reflection->getConstructor();

            if ($constructor === null) {
                return new $namespace();
            }

            $dependencies = $this->resolveDependencies($constructor->getParameters());
            return $reflection->newInstanceArgs($dependencies);
        }

        throw new Exception('hada class makaynch');
    }

    /**
     * @param \ReflectionParameter[] $parameters
     * @return void
     */
    public function resolveDependencies(array $parameters)
    {
        $dependencies = [];
        foreach ($parameters as $parameter) {
            $type = $parameter->getType();

            if ($type->isBuiltin()) {
                if ($parameter->isDefaultValueAvailable()) {
                    $dependencies[] = $parameter->getDefaultValue();
                    continue;
                }

                throw new Exception('maymkanch nkharjo');
            }

            $dependencies[] = $this->get($type->getName());
        }

        return $dependencies;
    }
}