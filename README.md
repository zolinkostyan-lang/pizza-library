# Pizza Library

Library with abstract classes `Pizza` and `PizzaStore`.

## Installation

    composer require your-vendor/pizza-library

## Classes

- `PizzaLibrary\Pizza` - abstract pizza: fields `name`, `sauce`, `toppings`; methods `prepare()`, `cut()`.
- `PizzaLibrary\PizzaStore` - abstract store: `orderPizza(string )` calls `createPizza()`, `prepare()`, `cut()`.

## Checks

    composer phpstan
    composer phpcs
