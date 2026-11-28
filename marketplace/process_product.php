<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $productName = $_POST['productName'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // Function to display product prices
    function displayPrice($productName, $price, $stock) {
        echo "Product: $productName\n";
        echo "Price: $price\n";
        echo "Stock: $stock\n";
    }

    displayPrice($productName, $price, $stock);
    
} else {
        echo "Invalid request method.";
    }
?>