<?php

/**
 * Interface defining the contract for all shape classes.
 */
interface Shape {
    public function calculateArea(): float;
}

/**
 * Circle implementation of Shape
 */
class Circle implements Shape {
    private float $radius;

    public function __construct(float $radius) {
        $this->radius = $radius;
    }

    public function calculateArea(): float {
        // Area of a circle: πr²
        return pi() * pow($this->radius, 2);
    }
}

/**
 * Square implementation of Shape
 */
class Square implements Shape {
    private float $side;

    public function __construct(float $side) {
        $this->side = $side;
    }

    public function calculateArea(): float {
        // Area of a square: side * side
        return $this->side * $this->side;
    }
}

// --- Practical Example ---

// We can store different objects in the same array because 
// they both implement the Shape interface.
$shapes = [
    "Large Circle" => new Circle(10),
    "Small Circle" => new Circle(2.5),
    "Big Square"   => new Square(8),
];

echo "--- Area Calculations ---\n";

foreach ($shapes as $name => $shape) {
    // We can safely call calculateArea() regardless of the specific class
    $area = number_format($shape->calculateArea(), 2);
    echo "{$name}: {$area}\n";
}