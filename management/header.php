<?php
require_once __DIR__ . '/../cons.php';
// require_once __DIR__ . '/../resources/css/style.css';
// require_once __DIR__ . '/../resources/js/admin.js';
require_once __DIR__ . '/../common_functions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Validation Engine CSS -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Validation-Engine/2.6.4/validationEngine.jquery.css">

    <!-- Validation Engine JS -->
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Validation-Engine/2.6.4/jquery.validationEngine.min.js"></script>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Validation-Engine/2.6.4/languages/jquery.validationEngine-en.min.js"></script>

    <!-- UIkit CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/uikit@3.20.8/dist/css/uikit.min.css" />

    <link rel="stylesheet" href="<?php echo RESOURCES_URL; ?>css/style.css">
    <script src="<?php echo RESOURCES_URL; ?>uikit-3.0.0-beta.9/js/uikit.min.js"></script>

    <style>
        body {
            overflow-x: hidden;
        }

        #sidebarMenu {
            min-height: calc(100vh - 56px);
            position: fixed;
            top: 56px;
            left: 0;
            z-index: 100;
            transition: transform 0.3s ease-in-out;
        }

        #sidebarMenu.show {
            transform: translateX(0);
        }

        @media (max-width: 767.98px) {
            #sidebarMenu {
                transform: translateX(-100%);
            }
        }

        @media (min-width: 768px) {
            #sidebarMenu {
                transform: translateX(0);
            }
        }

        main {
            margin-top: 56px;
            transition: margin-left 0.3s ease-in-out;
        }

        @media (min-width: 768px) {
            main {
                margin-left: 250px;
            }
        }

        .sidebar .nav-link {
            padding: 0.75rem 1rem;
            color: #333;
        }

        .sidebar .nav-link:hover {
            background-color: #e9ecef;
        }

        .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: white;
        }

        .sidebar .nav-link i {
            width: 20px;
        }
    </style>
</head>

<body>
    <script>
        var MGMT_URL = "<?php echo MGMT_URL; ?>";
    </script>

    <nav class="navbar navbar-dark bg-dark fixed-top">
        <div class="container-fluid">

            <!-- Sidebar toggle button -->
            <!-- <button class="btn btn-outline-light me-2"
            type="button"
            id="sidebarToggle">
      <i class="bi bi-list"></i>
    </button> -->
            <button class="btn btn-outline-light me-2" type="button" data-bs-toggle="collapse"
                data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false"
                aria-label="Toggle sidebar">
                <i class="bi bi-list"></i>
            </button>

            <!-- Logo + Heading -->
            <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
                <i class="bi bi-box-seam me-2"></i>
                <strong>Inventory</strong>
            </a>

            <!-- Logout -->
            <div class="ms-auto">
                <a href="logout.php" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>

        </div>
    </nav>
    <?php include __DIR__ . '/sidebar.php'; ?>