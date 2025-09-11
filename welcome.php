<?php
session_start();
if (!isset($_SESSION['name'])) {
    header("Location: index.html");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Welcome</title></head>
<body>
  <h1>Welcome, <?php echo $_SESSION['name']; ?>!</h1>
  <a href="logout.php">Logout</a>
</body>
</html>
