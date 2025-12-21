<?php
session_start();
include __DIR__ . '/../cons.php';
include __DIR__ . '/../config/db.php';
include __DIR__ . '/../functions.php';
// if (!isset($_SESSION['user_id'])) {
//     header("Location: auth/login.php");
// }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Validation Engine CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Validation-Engine/2.6.4/validationEngine.jquery.css">

<!-- Validation Engine JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Validation-Engine/2.6.4/jquery.validationEngine.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Validation-Engine/2.6.4/languages/jquery.validationEngine-en.min.js"></script>

<!-- UIkit CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/uikit@3.20.8/dist/css/uikit.min.css" />

<!-- UIkit JS -->
<!-- <script src="https://cdn.jsdelivr.net/npm/uikit@3.20.8/dist/js/uikit.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/uikit@3.20.8/dist/js/uikit-icons.min.js"></script> -->
<link rel="stylesheet" href="<?php echo RESOURCES_URL; ?>css/style.css">


<script src="<?php echo RESOURCES_URL; ?>uikit-3.0.0-beta.9/js/uikit.min.js"></script>

</head>

<body>

<script>
    var MGMT_URL = "<?php echo MGMT_URL ; ?>";
    var AUTH_URL = "<?php echo AUTH_URL ; ?>";
    var SITE_URL = "<?php echo SITE_URL ; ?>";
</script>

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <button class="navbar-toggler me-2" type="button"
        data-bs-toggle="collapse"
        data-bs-target="#sidebarMenu"
        aria-controls="sidebarMenu"
        aria-expanded="false"
        aria-label="Toggle sidebar">
    <span class="navbar-toggler-icon"></span>
</button>

    <a class="navbar-brand" href="../dashboard.php">Inventory</a>
    <a class="btn btn-danger btn-sm" href="../auth/logout.php">Logout</a>
  </div>
</nav>

<div class="container mt-4">
