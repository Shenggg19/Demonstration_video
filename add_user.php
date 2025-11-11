<?php
include 'db.php';
$name = $_POST['name'];
$email = $_POST['email'];
$position = $_POST['position'];
$conn->query("INSERT INTO employees (name, email, position) VALUES ('$name', '$email', '$position')");
?>