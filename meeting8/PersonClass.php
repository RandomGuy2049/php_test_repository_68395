<?php
class Person {
    private $name;
    private $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function getName() {
        return $this->name;
    }

    public function getAge() {
        return $this->age;
    }

    public function setName($newName) {
        $this->name = $newName;
    }

    public function setAge($newAge) {
        if ($newAge >= 0) {
            $this->age = $newAge;
        } else {
            echo "Age cannot be negative.";
        }
    }
}
?>