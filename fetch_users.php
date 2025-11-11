<?php
include 'db.php';
$result = $conn->query("SELECT * FROM employees ORDER BY id DESC");

while ($row = $result->fetch_assoc()) {
  echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['email']}</td>
    <td>{$row['position']}</td>
    <td>
      <button class='btn btn-warning btn-sm edit-btn' data-id='{$row['id']}'>Edit</button>
      <button class='btn btn-danger btn-sm delete-btn' data-id='{$row['id']}'>Delete</button>
    </td>
  </tr>";
}
?>
