<?php
/* ===============================
   Vehicle Interface
================================ */
interface Vehicle {
    public function startEngine();
    public function stopEngine();
}

/* ===============================
   Car Class
   - Encapsulation
   - Implements Vehicle
================================ */
class Car implements Vehicle {

    // Private properties
    private $make;
    private $model;
    private $year;

    // Constructor
    public function __construct($make, $model, $year) {
        $this->make  = $make;
        $this->model = $model;
        $this->year  = $year;
    }

    // Getters & Setters
    public function getMake() {
        return $this->make;
    }

    public function setMake($make) {
        $this->make = $make;
    }

    public function getModel() {
        return $this->model;
    }

    public function setModel($model) {
        $this->model = $model;
    }

    public function getYear() {
        return $this->year;
    }

    public function setYear($year) {
        $this->year = $year;
    }

    // Methods
    public function start() {
        echo "Car started.<br>";
    }

    public function displayInfo() {
        echo "Make: {$this->make}, Model: {$this->model}, Year: {$this->year}<br>";
    }

    // Method to be overridden
    public function getDescription() {
        return "This is a car.";
    }

    // Interface methods
    public function startEngine() {
        echo "Engine started.<br>";
    }

    public function stopEngine() {
        echo "Engine stopped.<br>";
    }
}

/* ===============================
   ElectricCar Class
   - Inheritance
   - Method Overriding
================================ */
class ElectricCar extends Car {

    private $batteryCapacity;

    public function __construct($make, $model, $year, $batteryCapacity) {
        parent::__construct($make, $model, $year);
        $this->batteryCapacity = $batteryCapacity;
    }

    // Getter & Setter
    public function getBatteryCapacity() {
        return $this->batteryCapacity;
    }

    public function setBatteryCapacity($batteryCapacity) {
        $this->batteryCapacity = $batteryCapacity;
    }

    // New method
    public function charge() {
        echo "Electric car is charging.<br>";
    }

    // Overridden method
    public function getDescription() {
        return "This is an electric car with a battery capacity of {$this->batteryCapacity} kWh.";
    }
}

/* ===============================
   Object Creation & Testing
================================ */
$car = new Car("Toyota", "Corolla", 2022);
$car->start();
$car->displayInfo();
echo $car->getDescription() . "<br>";
$car->startEngine();
$car->stopEngine();

echo "<hr>";

$electricCar = new ElectricCar("Tesla", "Model 3", 2024, 75);
$electricCar->start();
$electricCar->displayInfo();
$electricCar->charge();
echo $electricCar->getDescription() . "<br>";
$electricCar->startEngine();
$electricCar->stopEngine();
?>
