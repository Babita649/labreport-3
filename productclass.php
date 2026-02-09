<?php

class Product {

    // Properties
    private $description;
    private $quantity;
    private $price;

    // Constructor
    public function __construct($description, $quantity, $price) {

        // Validation
        if (!is_string($description)) {
            echo "Error: Description must be a string.<br>";
            return;
        }

        if (!is_numeric($quantity)) {
            echo "Error: Quantity must be a number.<br>";
            return;
        }

        if (!is_numeric($price)) {
            echo "Error: Price must be a number.<br>";
            return;
        }

        $this->description = $description;
        $this->quantity = $quantity;
        $this->price = $price;
    }

    // Getter & Setter for description
    public function getDescription() {
        return $this->description;
    }

    public function setDescription($description) {
        if (is_string($description)) {
            $this->description = $description;
        }
    }

    // Getter & Setter for quantity
    public function getQuantity() {
        return $this->quantity;
    }

    public function setQuantity($quantity) {
        if (is_numeric($quantity)) {
            $this->quantity = $quantity;
        }
    }

    // Getter & Setter for price
    public function getPrice() {
        return $this->price;
    }

    public function setPrice($price) {
        if (is_numeric($price)) {
            $this->price = $price;
        }
    }

    // Calculate total price
    public function calculatePrice() {
        return $this->quantity * $this->price;
    }
}

/* ===============================
   Object Creation
================================ */

$product = new Product("Laptop", 2, 750);

/* ===============================
   Output
================================ */

echo "Description: " . $product->getDescription() . "<br>";
echo "Quantity: " . $product->getQuantity() . "<br>";
echo "Price: " . $product->getPrice() . "<br>";
echo "Total Price: " . $product->calculatePrice();

?>
