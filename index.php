<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login/Register</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <div class="container">

    <div class="form-box active" id="login-form">
      <form action="login.php" method="POST">
        
        <h2>Login</h2>
        <input type="email" name="email" placeholder="Email" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit" name="submit">Login</button>
        <p>Don't have an account? 
          <a href="#" onclick="showForm('register-form')">Register</a>
        </p>
      </form>
    </div>


    <div class="form-box" id="register-form">
<form action="register.php" method="POST">
    <h2>Register</h2>
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit" name="register">Register</button>
    <p>Already have an account? 
    <a href="#" onclick="showForm('login-form')">Login</a>
</form>

    </div>
  </div>

  <script src="script.js"></script>
</body>
</html>
