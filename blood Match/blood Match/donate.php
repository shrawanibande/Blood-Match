<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $bloodType = $_POST['blood-type'];
    $location = $_POST['location'];

    // Basic server-side validation to ensure data is not empty
    if (empty($name) || empty($bloodType) || empty($location)) {
        echo "All fields are required.";
        exit;
    }

    // Database connection (modify credentials as needed)
    $conn = new mysqli('localhost', 'root', '', 'blood_donation');
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO donations (name, blood_type, location) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $name, $bloodType, $location);
    
    // Execute and provide feedback
    if ($stmt->execute()) {
        echo "Thank you, $name! Your blood donation has been registered.";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
