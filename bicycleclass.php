<?php

class Bicycle {

    // Public properties
    public $brand;
    public $model;
    public $year;
    public $description = "Used bicycle"; // default value
    public $weight; // stored in grams

    // Constructor
    public function __construct($brand, $model, $year, $weight, $description = "Used bicycle") {
        $this->brand = $brand;
        $this->model = $model;
        $this->year  = $year;
        $this->weight = $weight;
        $this->description = $description;
    }

    // Getter: Bike information
    public function getInfo() {
        return "{$this->brand} {$this->model} ({$this->year})";
    }

    // Setter: Weight (in grams)
    public function setWeight($weight) {
        $this->weight = $weight;
    }

    // Getter: Weight (grams or kilograms)
    public function getWeight($inKg = false) {
        if ($inKg) {
            return $this->weight / 1000 . " kg";
        }
        return $this->weight . " g";
    }
}

/* ===============================
   Create Objects
================================ */

// Bicycle 1
$bike1 = new Bicycle("Trek", "FX 3", 2022, 12000);
$bike1->description = "Hybrid bicycle";

// Bicycle 2
$bike2 = new Bicycle("Giant", "Escape 2", 2021, 13500);
$bike2->description = "Road bicycle";

/* ===============================
   Output
================================ */

echo "<h3>Bicycle 1</h3>";
echo $bike1->getInfo() . "<br>";
echo "Weight (kg): " . $bike1->getWeight(true) . "<br>";
echo "Weight (g): " . $bike1->getWeight() . "<br>";

echo "<hr>";

echo "<h3>Bicycle 2</h3>";
echo $bike2->getInfo() . "<br>";
echo "Weight (kg): " . $bike2->getWeight(true) . "<br>";
echo "Weight (g): " . $bike2->getWeight() . "<br>";

?>
