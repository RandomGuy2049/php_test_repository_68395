<?php
    require_once __DIR__ . '/MarketPlaceClass.php';
    require_once __DIR__ . '/ProductClass.php';

    $market = new Marketplace();

    $product1 = new Product("Laptop", 1200, 10);
    $product2 = new Product("Smartphone", 800, 20);

    $market->addProduct($product1);
    $market->addProduct($product2);

    $market->displayProducts();
?>