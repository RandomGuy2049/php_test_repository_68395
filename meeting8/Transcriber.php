<?php
class Transcriber {
    private $people = [];
    private $products = [];


    public function addPerson($person) {
        $this->people[] = $person;
    }

    public function displayPeople() {
        echo "People:\n";
        foreach ($this->people as $person) {
            echo "Name: " . $person->getName() . ", Age: " . $person->getAge() . "\n";
        }
    }

    public function addProduct($product) {
        $this->products[] = $product;
    }

    public function displayProducts() {
        echo "Marketplace Products:\n";
        foreach ($this->products as $product) {
            echo "Product Name: " . $product->getName() . ", Price: " . $product->getPrice() . ", Quantity: " . $product->getQuantity() . "\n";
        }
    }
}
?>