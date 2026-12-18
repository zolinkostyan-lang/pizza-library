<?php

declare(strict_types=1);

namespace PizzaLibrary;

abstract class PizzaStore
{
    public function orderPizza(string $type): ?Pizza
    {
        $pizza = $this->createPizza($type);

        if ($pizza === null) {
            return null;
        }

        $pizza->prepare();
        $pizza->cut();

        return $pizza;
    }

    abstract public function createPizza(string $type): ?Pizza;
}
