<?php

include('../includes/header.php');
include('../includes/sidebar.php');

$productCount = 0;
$supplierCount = 0;

$lowStock = 0;

?>

<div class="row">
  <div class="col-md-3">
    <div class="card text-bg-primary mb-3">
      <div class="card-body">
        <h5>Products</h5>
        <h3><?= $productCount ?></h3>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card text-bg-success mb-3">
      <div class="card-body">
        <h5>Suppliers</h5>
        <h3><?= $supplierCount ?></h3>
      </div>
    </div>
  </div>
</div>

<?php if($lowStock == 0): ?>
<div class="alert alert-warning">
  <strong>Low Stock Alert!</strong>
  <ul>
    <?php /*
    <?php foreach($lowStock as $p): ?>
      <li><?= $p['product_name'] ?> (<?= $p['quantity'] ?> left)</li>
    <?php endforeach; ?>
    */ ?>
  </ul>
</div>
<?php endif; ?>


<?php include('../includes/footer.php'); ?>
