<?php

/* ===============================
   User Class
================================ */
class User {

    protected $name;
    protected $surname;
    protected $username;

    protected $is_admin = false;

    // Constructor
    public function __construct($name, $surname, $username) {
        $this->name = $name;
        $this->surname = $surname;
        $this->username = $username;
    }

    // Check if admin
    public function isAdmin() {
        return $this->is_admin;
    }

    // Print full name
    public function printFullName() {
        if ($this->is_admin) {
            return "{$this->name} {$this->surname} (admin)";
        }
        return "{$this->name} {$this->surname}";
    }
}

/* ===============================
   Customer Class
================================ */
class Customer extends User {

    private $city;
    private $state;
    private $country;

    // Same constructor as parent
    public function __construct($name, $surname, $username) {
        parent::__construct($name, $surname, $username);
    }

    // Setters & Getters
    public function setCity($city) {
        $this->city = $city;
    }

    public function getCity() {
        return $this->city;
    }

    public function setState($state) {
        $this->state = $state;
    }

    public function getState() {
        return $this->state;
    }

    public function setCountry($country) {
        $this->country = $country;
    }

    public function getCountry() {
        return $this->country;
    }

    // Location method
    public function location() {
        return "{$this->city}, {$this->state}, {$this->country}";
    }
}

/* ===============================
   AdminUser Class
================================ */
class AdminUser extends User {

    // Same constructor as parent
    public function __construct($name, $surname, $username) {
        parent::__construct($name, $surname, $username);
        $this->is_admin = true;
    }
}

/* ===============================
   Object Creation
================================ */

// Normal User
$user = new User("Hari", "Sharma", "hari123");

// Admin User
$admin = new AdminUser("Sita", "Karki", "admin01");

// Customer
$customer = new Customer("Ram", "Thapa", "ramt");
$customer->setCity("Kathmandu");
$customer->setState("Bagmati");
$customer->setCountry("Nepal");

/* ===============================
   Output
================================ */

echo "<h3>User</h3>";
echo "Full Name: " . $user->printFullName() . "<br>";
echo "Is Admin: " . ($user->isAdmin() ? "Yes" : "No") . "<br>";

echo "<hr>";

echo "<h3>Admin User</h3>";
echo "Full Name: " . $admin->printFullName() . "<br>";
echo "Is Admin: " . ($admin->isAdmin() ? "Yes" : "No") . "<br>";

echo "<hr>";

echo "<h3>Customer</h3>";
echo "Full Name: " . $customer->printFullName() . "<br>";
echo "Is Admin: " . ($customer->isAdmin() ? "Yes" : "No") . "<br>";
echo "Location: " . $customer->location() . "<br>";

?>
