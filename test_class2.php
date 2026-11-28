<?php
class Test_class 
{
    public function testMethod()
    {
        echo "This is a test method.";
    }
}

$test = new Test_class();
$test->testMethod();

class Product {
    public string $name;
    public int $price;

    public function __construct(string $name, int $price) {
        $this->name = $name;
        $this->price = $price;
    }

    public function printProduct() { 
        echo "product name ($this->name) and price ($this->price)"; 
        return "Product name: $this->name, Price: $this->price";
    }

}

$product = new Product("Sample Product", 19.99);
$product->name = "Sample Product";
$product->price = 19.99;

$product2 = new Product("Another Product", 29.99);
$product2->printProduct();

echo "Product Name: " . $product->name;
?>