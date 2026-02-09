<?php

/* ===============================
   Student Class
================================ */
class Student {

    // Public properties
    public $name;
    public $surname;
    public $country;

    // Private property
    private $tuition = 1500;

    // Protected property
    protected $indexNumber = "TU-001";

    /* --------- Getters --------- */
    public function getName() {
        return $this->name;
    }

    public function getSurname() {
        return $this->surname;
    }

    /* --------- Public Method --------- */
    public function helloWorld() {
        return "Hello World";
    }

    /* --------- Protected Method --------- */
    protected function helloFamily() {
        return "Hello Family";
    }

    /* --------- Private Method --------- */
    private function helloMe() {
        return "Hello me!";
    }

    /* --------- Private Getter --------- */
    private function getTuition() {
        return $this->tuition;
    }

    /* --------- Public method to access private methods --------- */
    public function callPrivateMethods() {
        echo $this->helloMe() . "<br>";
        echo "Tuition: " . $this->getTuition() . "<br>";
    }
}

/* ===============================
   PartTimeStudent Class
================================ */
class PartTimeStudent extends Student {

    // Public method calling protected method
    public function helloParent() {
        return $this->helloFamily();
    }
}

/* ===============================
   Object Creation
================================ */

// Student object
$student = new Student();
$student->name = "Hari";
$student->surname = "Sharma";
$student->country = "Nepal";

// PartTimeStudent object
$ptStudent = new PartTimeStudent();
$ptStudent->name = "Babita";
$ptStudent->surname = "Lamichhane";
$ptStudent->country = "Nepal";

/* ===============================
   Method Calls
================================ */

echo "<h3>Student</h3>";
echo "Name: " . $student->getName() . "<br>";
echo "Surname: " . $student->getSurname() . "<br>";
echo $student->helloWorld() . "<br>";
$student->callPrivateMethods();

echo "<hr>";

echo "<h3>Part-Time Student</h3>";
echo "Name: " . $ptStudent->getName() . "<br>";
echo "Surname: " . $ptStudent->getSurname() . "<br>";
echo $ptStudent->helloWorld() . "<br>";
echo $ptStudent->helloParent() . "<br>";
$ptStudent->callPrivateMethods();

?>
