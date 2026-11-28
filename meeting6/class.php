<?php

class Person {
    public string $name;
    public int $age;

    public function setName($name) {
        $this->name = $name;
    }

    public function setAge($age) {
        $this->age = $age;
    }

    public function getName() {
        return $this->name;
    }

    public function getAge() {
        return $this->age;
    }
}
 
$person = new Person();
$person->setName("John Doe");
$person->setAge(30);

$person->getName(); // Returns "John Doe"
$person->getAge();  // Returns 30

echo "Person Name: " . $person->getName() . "<br>";
echo "Person Age: " . $person->getAge() . "<br>";

class Product {
    public string $name;
    public int $price;
    public int $quantity;

    public function __construct(string $name, int $price, int $quantity) {
        $this->name = $name;
        $this->price = $price;
        $this->quantity = $quantity;
    }

    public function calculateTotalPrice() {
        return $this->price * $this->quantity;
    }
}

$product = new Product("Sample Product", 20, 3);
$totalPrice = $product->calculateTotalPrice(); // Returns 60

echo "Product Name: " . $product->name . "<br>";
echo "Product Price: " . $product->price . "<br>";
echo "Product Quantity: " . $product->quantity . "<br>";
echo "Total Price: " . $totalPrice . "<br>";