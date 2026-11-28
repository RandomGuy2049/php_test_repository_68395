<?php
class Marketplace {
    private $products = [];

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