<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Function to display form data
    function displayFormData($name, $email, $message) {
        echo "Name: $name\n";
        echo "Email: $email\n";
        echo "Message: $message\n";
    }

    displayFormData($name, $email, $message);
    
} else {
        echo "Invalid request method.";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application</title>
</head>
<body>
    <form action="process2.php" method="post">
        <label for="name">Number1:</label>
        <input type="number" id="number1" name="number1" required><br><br>

        <label for="email">Number2:</label>
        <input type="number" id="number2" name="number2" required><br><br>

        <div class="form-group">
            <label for="operator">Operation</label>
            <select name="operator" id="operator">
                <option value="+">+ (Addition)</option>
                <option value="-">- (Subtraction)</option>
                <option value="*">&times; (Multiplication)</option>
                <option value="/">&divide; (Division)</option>
            </select>
        </div>

        <input type="submit" value="Submit">
</body>
</html>