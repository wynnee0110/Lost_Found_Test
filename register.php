<?php
include 'config.php';

if (isset($_POST['register'])) {
    $username     = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
        echo "Registered successfully. <a href='index.html'>Login</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
