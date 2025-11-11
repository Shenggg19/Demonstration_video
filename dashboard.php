<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="p-4">

<div class="container">
  <h3>Welcome, <?php echo $_SESSION['user']; ?>!</h3>
  <a href="logout.php" class="btn btn-danger mb-3">Logout</a>

  <form id="addForm" class="row g-2 mb-4">
    <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
    <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
    <div class="col-md-3"><input type="text" name="position" class="form-control" placeholder="Position" required></div>
    <div class="col-md-3"><button type="submit" class="btn btn-primary w-100">Add Employee</button></div>
  </form>

  <table class="table table-bordered text-center">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Position</th><th>Actions</th></tr></thead>
    <tbody id="employeeTable"></tbody>
  </table>
</div>

<script src="script.js"></script>
</body>
</html>