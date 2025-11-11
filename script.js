$(document).ready(function () {
  loadEmployees();

  function loadEmployees() {
    $.get("fetch_users.php", function (data) {
      $("#employeeTable").html(data);
    });
  }

  // Add Employee
  $("#addForm").submit(function (e) {
    e.preventDefault();
    $.post("add_user.php", $(this).serialize(), function () {
      loadEmployees();
      $("#addForm")[0].reset();
    });
  });

  // Delete Employee
  $(document).on("click", ".delete-btn", function () {
    let id = $(this).data("id");
    if (confirm("Are you sure you want to delete this employee?")) {
      $.post("delete_user.php", { id: id }, function () {
        loadEmployees();
      });
    }
  });

  // Edit Employee
  $(document).on("click", ".edit-btn", function () {
    let id = $(this).data("id");
    let name = prompt("Enter new name:");
    let email = prompt("Enter new email:");
    let position = prompt("Enter new position:");
    if (name && email && position) {
      $.post("update_user.php", { id, name, email, position }, function () {
        loadEmployees();
      });
    }
  });
});