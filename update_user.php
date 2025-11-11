<?php
include 'db.php';
$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$position = $_POST['position'];
$conn->query("UPDATE employees SET name='$name', email='$email', position='$position' WHERE id=$id");
?>
