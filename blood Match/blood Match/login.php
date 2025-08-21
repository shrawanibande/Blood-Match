<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Assume a database connection is available
    // Replace with your database connection code
    $conn = new mysqli('localhost', 'root', '', 'blood_donation');
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param('ss', $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $_SESSION['email'] = $email;
        header('Location: ../index.html');
    } else {
        echo "Invalid login details.";
    }
}
?>
