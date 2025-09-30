<?php
require 'vendor/autoload.php'; // from Composer (mongodb library)

// Connect to MongoDB
$client = new MongoDB\Client("mongodb://localhost:27017");

// Select database & collection
$collection = $client->internship->profiles;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $age = $_POST['age'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $contact = $_POST['contact'] ?? '';

    if ($email && $age && $dob && $contact) {
        // Insert/Update document
        $collection->updateOne(
            ['email' => $email],  // find by email
            ['$set' => ['age' => $age, 'dob' => $dob, 'contact' => $contact]],
            ['upsert' => true]    // insert if not exists
        );

        echo "Profile saved in MongoDB!";
    } else {
        echo "All fields are required!";
    }
} else {
    echo "Invalid request method.";
}
?>
