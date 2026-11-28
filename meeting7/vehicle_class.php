<?php
class Vehicle {
    public string $brand;
    public string $model;

    public function __construct(string $brand, string $model) {
        $this->brand = $brand;
        $this->model = $model;
    }

    public function displayInfo() {
        return "Brand: " . $this->brand . ", Model: " . $this->model;
    }
}

class Car extends Vehicle {
    public int $numDoors;

    public function __construct(string $brand, string $model, int $numDoors) {
        parent::__construct($brand, $model);
        $this->numDoors = $numDoors;
    }

    public function displayInfo() {
        return parent::displayInfo() . ", Number of Doors: " . $this->numDoors;
    }
}

class Motorcycle extends Vehicle {
    public bool $hasSidecar;

    public function __construct(string $brand, string $model, bool $hasSidecar) {
        parent::__construct($brand, $model);
        $this->hasSidecar = $hasSidecar;
    }

    public function displayInfo() {
        return parent::displayInfo() . ", Has Sidecar: " . ($this->hasSidecar ? "Yes" : "No");
    }
}

$car = new Car("Toyota", "Camry", 4);
echo $car->displayInfo(); // Output: Brand: Toyota, Model: Camry,

$motorcycle = new Motorcycle("Harley-Davidson", "Street 750", false);
echo $motorcycle->displayInfo(); // Output: Brand: Harley-Davidson, Model: Street 750, Has Sidecar: No