<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $number1 = $_POST['number1'];
    $number2 = $_POST['number2'];
    $operator = $_POST['operator'];

    // Function to perform calculation
    function calculate($number1, $number2, $operator) {
        switch ($operator) {
            case '+':
                return $number1 + $number2;
            case '-':
                return $number1 - $number2;
            case '*':
                return $number1 * $number2;
            case '/':
                return $number2 != 0 ? $number1 / $number2 : "Error: Division by zero";
            default:
                return "Error: Invalid operator";
        }
    }

    $result = calculate($number1, $number2, $operator);
    
    echo "Result: $result";
} else {
        echo "Invalid request method.";
    }
?>