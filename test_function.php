<?php

// Function to display product prices
function displayPrice($productName, $price) {
    echo "Product: $productName";
    echo "Price: $price";
}

// Information:
$productName = "Product A";
$price = 20;

displayPrice($productName, $price);

// Return function
function countTotal(int $discount = 0) {
    $total = 50000;
    $total -= $discount;

    return $total;
}

$finalTotal = countTotal();

echo "Total {$finalTotal}";

// Built-in functions
echo "Hello World";

$numbers = [1, 2, 3, 4, 5];
echo count($numbers);

$text = "Hello";
echo strlen($text);

echo date("Y-m-d H:i:s");

$colors=["red", "green", "blue"];
echo implode(", ", $colors);
?>