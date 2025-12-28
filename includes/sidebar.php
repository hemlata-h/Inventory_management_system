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

    <a class="navbar-brand" href="<?php echo SITE_URL; ?>/dashboard.php">
      Inventory
    </a>

    <a class="btn btn-danger btn-sm" href="<?php echo SITE_URL; ?>/auth/logout.php">
      Logout
    </a>
  </div>
</nav>

<div class="container-fluid mt-4">
  <div class="row">

    <nav class="col-md-3 col-lg-2 bg-dark sidebar collapse" id="sidebarMenu">
      <div class="pt-3">
        <ul class="nav flex-column">

          <li class="nav-item">
            <a class="nav-link text-white" href="<?php echo SITE_URL; ?>/dashboard.php">
              Dashboard
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link text-white" href="<?php echo MGMT_URL; ?>/products/products.php">
              Products
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link text-white" href="<?php echo MGMT_URL; ?>/categories/index.php">
              Categories
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link text-white" href="<?php echo MGMT_URL; ?>/orders/index.php">
              Orders
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link text-white" href="<?php echo MGMT_URL; ?>/users/index.php">
              Users
            </a>
          </li>

        </ul>
      </div>
    </nav>

    <main class="col-md-9 col-lg-10 px-4">
