<?php
class Product {
    private $name;
    private $price;
    private $quantity;

    public function __construct($name, $price, $quantity) {
        $this->name = $name;
        $this->price = $price;
        $this->quantity = $quantity;
    }

    public function getName() {
        return $this->name;
    }

    public function getPrice() {
        return $this->price;
    }

    public function getQuantity() {
        return $this->quantity;
    }

    public function setPrice($newPrice) {
        if ($newPrice >= 0) {
            $this->price = $newPrice;
        } else {
            echo "Price cannot be negative.";
        }
    }

    public function setQuantity($newQuantity) {
        if ($newQuantity >= 0) {
            $this->quantity = $newQuantity;
        } else {
            echo "Quantity cannot be negative.";
        }
    }
}
?>