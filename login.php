<?php
include 'config.php';
session_start();

if (isset($_POST['submit'])) {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user   = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['name'] = $user['name'];
        
        header("Location: http://localhost:5173");
        exit();

        
    } else {
        echo "Invalid email or password. <a href='index.html'>Try again</a>";
    }
}
?>
