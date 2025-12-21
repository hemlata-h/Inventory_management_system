<?php
include('../includes/header.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $role  = $_POST['role'];

    // 🔐 Hash the password
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert user
    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password, role) VALUES (?,?,?,?)"
    );
    $stmt->execute([$name, $email, $password, $role]);

    $success = "User registered successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <div class="col-md-5 mx-auto">
    <div class="card">
      <div class="card-header text-center">Register User</div>
      <div class="card-body">

        <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

        <form method="post">
          <input type="text" name="name" class="form-control mb-2" placeholder="Full Name" required>
          <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
          <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

          <select name="role" class="form-control mb-3">
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
          </select>

          <button class="btn btn-primary w-100">Register</button>
        </form>

      </div>
    </div>
  </div>
</div>

</body>
</html>
