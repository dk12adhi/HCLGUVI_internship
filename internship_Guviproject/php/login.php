<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    
    $dummyUser = [
        "email" => "test@example.com",
        "password" => "12345",
        "name" => "Adithya"
    ];

    if ($email === $dummyUser['email'] && $password === $dummyUser['password']) {
        echo "Success|" . $dummyUser['name'];
    } else {
        echo "Invalid email or password";
    }
} else {
    echo "Invalid request method";
}
?>
