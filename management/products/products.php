<?php
// include('../config/db.php');
include __DIR__.'/../../includes/header.php';



?>

<h3>Add Product</h3>
<form method="post">
  <input class="form-control mb-2" name="name" placeholder="Product Name" required>
  
  <select class="form-control mb-2" name="category">
    <?php foreach($categories as $c): ?>
      <option value="<?= $c['id'] ?>"><?= $c['category_name'] ?></option>
    <?php endforeach; ?>
  </select>

  <select class="form-control mb-2" name="supplier">
    <?php foreach($suppliers as $s): ?>
      <option value="<?= $s['id'] ?>"><?= $s['supplier_name'] ?></option>
    <?php endforeach; ?>
  </select>

  <input class="form-control mb-2" name="price" type="number" placeholder="Price">
  <input class="form-control mb-2" name="min_qty" type="number" placeholder="Min Quantity">

  <button class="btn btn-success">Save</button>
</form>

<?php include __DIR__.'/../../includes/footer.php'; ?>
