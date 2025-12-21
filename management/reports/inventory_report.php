<?php
include('../config/db.php');
include('../includes/header.php');

// $products = $conn->query(
//   "SELECT p.product_name, c.category_name, p.quantity
//    FROM products p
//    JOIN categories c ON p.category_id = c.id"
// )->fetchAll();

$products = [];
?>

<h3>Inventory Report</h3>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>Product</th>
      <th>Category</th>
      <th>Quantity</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($products as $p): ?>
    <tr>
      <td><?= $p['product_name'] ?></td>
      <td><?= $p['category_name'] ?></td>
      <td><?= $p['quantity'] ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include('../includes/footer.php'); ?>
