<?php
include '../cons.php';
if(isset($_SESSION['user_det'])){
    unset($_SESSION['user_det']);
}
header("Location: " .SITE_URL."/auth/login/login.php");
