<?php
class Shape {
    public int $length;
    public int $width;

    public function __construct(int $length, int $width) {
        $this->length = $length;
        $this->width = $width;
    }

    public function calculateArea() {
        return $this->length * $this->width;
    }
}

class Rectangle extends Shape {
    public function calculateArea() {
        return $this->length * $this->width;
    }
}

class Circle extends Shape {
    public function calculateArea() {
        return pi() * pow($this->length / 2, 2);
    }
}

$rectangle = new Rectangle(5, 10);
echo "Rectangle Area: " . $rectangle->calculateArea(); // Output: Rectangle Area: 50

$circle = new Circle(10, 0);
echo "Circle Area: " . $circle->calculateArea(); // Output: Circle Area: 78.53981633974483