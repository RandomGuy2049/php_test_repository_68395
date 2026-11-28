<?php
    require_once __DIR__ . '/Transcriber.php';
    require_once __DIR__ . '/PersonClass.php';
    require_once __DIR__ . '/ProductClass.php';

    $transcriber = new Transcriber();

    $person = new Person("Alice", 30);
    $product = new Product("Laptop", 1200, 10);

    $transcriber->addPerson($person);
    $transcriber->displayPeople();

    $transcriber->addProduct($product);
    $transcriber->displayProducts();
?>