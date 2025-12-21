<?php
include('../../includes/header.php');
// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     // echo "<pre>";
//     // print_r($_POST);
//     // die;
//     $email = $_POST['email'];
//     $password = $_POST['password'];

//     $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
//     $stmt->execute([$email]);
//     $user = $stmt->fetch();

//     if ($user && password_verify($password, $user['password'])) {
//         $_SESSION['user_id'] = $user['id'];
//         $_SESSION['role'] = $user['role'];
//         header("Location: ../dashboard.php");
//     } else {
//         $error = "Invalid login details";
//     }
// }
?>

<div class="col-md-4 mx-auto">
    <div class="card">
      <div class="card-header text-center">Login</div>
      <div class="card-body">
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form id="login_form">
          <input type="hidden" name="action" value="submit_login_form">
          <input type="email" name="email" class="form-control mb-3 validate[required]" placeholder="Email">
          <input type="password" name="password" class="form-control mb-3 validate[required]" placeholder="Password">
          <button class="btn btn-primary w-100">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include('../../includes/footer.php'); ?>
