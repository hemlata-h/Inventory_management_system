<?php
include('../../includes/header.php');
if(isset($_SESSION['user_det'])){
   header("Location:".SITE_URL.'/dashboard.php');
   exit;
}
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
