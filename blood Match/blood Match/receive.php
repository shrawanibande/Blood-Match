<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $bloodType = $_POST['blood-type'];
    $location = $_POST['location'];

    // Assume a database connection is available
    $conn = new mysqli('localhost', 'root', '', 'blood_donation');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO requests (name, blood_type, location) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $name, $bloodType, $location);
    $stmt->execute();

    echo "Your request for blood has been submitted!";
}
?>
