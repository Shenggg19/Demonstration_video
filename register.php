<?php
include 'db.php';

if (isset($_POST['register'])) {
  $username = $_POST['username'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $check = $conn->query("SELECT * FROM users WHERE username='$username'");
  if ($check->num_rows > 0) {
    $error = "Username already exists!";
  } else {
    $conn->query("INSERT INTO users (username, password) VALUES ('$username', '$password')");
    echo "<script>alert('Registration successful! You can now log in.'); window.location='login.php';</script>";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register - CRUD System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
  <h2>Register</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit" name="register">Register</button>
  </form>
  <p>Already have an account? <a href="login.php">Login here</a></p>
  <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
</div>
</body>
</html>