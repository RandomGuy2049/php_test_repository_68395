<?php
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

class ElectronicProduct extends Product {
    public string $brand;
    public string $model;

    public function __construct(string $name, int $price, int $quantity, string $brand, string $model) {
        parent::__construct($name, $price, $quantity);
        $this->brand = $brand;
        $this->model = $model;
    }

    public function getProductDetails() {
        return "Brand: " . $this->brand . ", Model: " . $this->model;
    }
}

$product = new ElectronicProduct("Smartphone", 500, 2, "BrandX", "ModelY");
$totalPrice = $product->calculateTotalPrice(); // Returns 1000

echo "Product Name: " . $product->name . "<br>";
echo "Product Price: " . $product->price . "<br>";
echo "Product Quantity: " . $product->quantity . "<br>";
echo "Total Price: " . $totalPrice . "<br>";

class DigitalProduct extends Product {
    public function PriceCount() {
        return $this->price * 0.8;
    }
}

class PhysicalProduct extends Product {
    public function PriceCount() {
        return $this->price * 1.2;
    }
}

function calculateTotalPrice(array $products, callable $calculator) {
    $totalPrice = 0;

    foreach ($products as $product) {
        $totalPrice += $calculator($product);
    }

    return $totalPrice;
}

$digitalProduct = new DigitalProduct("E-book", 10, 5);
$physicalProduct = new PhysicalProduct("Laptop", 1000, 1);

$productArray = [$digitalProduct, $physicalProduct];
$totalPrice2 = calculateTotalPrice($productArray, fn($product) => $product->calculateTotalPrice());

echo "Total Price of Products: " . $totalPrice2 . "<br>";
?>