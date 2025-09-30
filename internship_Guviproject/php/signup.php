<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $password = htmlspecialchars($_POST['password'] ?? '');

    // Temporary: just return a success message for testing AJAX
    if ($name && $email && $password) {
        echo "Registered successfully! Welcome, " . $name;
    } else {
        echo "Please provide name, email and password.";
    }
} else {
    echo "Invalid request method.";
}
?>
