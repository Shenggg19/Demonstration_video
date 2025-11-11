<?php
session_start();
include 'db.php';

if (isset($_SESSION['user'])) {
  header("Location: dashboard.php");
  exit();
}

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE username='$username'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
      $_SESSION['user'] = $user['username'];
      header("Location: dashboard.php");
      exit();
    } else {
      $error = "Invalid password!";
    }
  } else {
    $error = "User not found!";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - CRUD System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
  <h2>Login</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit" name="login">Login</button>
  </form>
  <p>Don’t have an account? <a href="register.php">Register</a></p>
  <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
</div>
</body>
</html>