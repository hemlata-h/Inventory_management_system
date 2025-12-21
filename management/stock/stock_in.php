<?php
include('../config/db.php');
include('../includes/header.php');

$products = $conn->query("SELECT * FROM products")->fetchAll();

if ($_POST) {
    $pid = $_POST['product'];
    $qty = $_POST['qty'];

    $conn->prepare("INSERT INTO stock_in (product_id, quantity) VALUES (?,?)")
         ->execute([$pid, $qty]);

    $conn->prepare("UPDATE products SET quantity = quantity + ? WHERE id = ?")
         ->execute([$qty, $pid]);
}
?>

<h3>Stock In</h3>
<form method="post">
  <select name="product" class="form-control mb-2">
    <?php foreach($products as $p): ?>
      <option value="<?= $p['id'] ?>"><?= $p['product_name'] ?></option>
    <?php endforeach; ?>
  </select>
  <input type="number" name="qty" class="form-control mb-2" required>
  <button class="btn btn-primary">Add Stock</button>
</form>

<?php include('../includes/footer.php'); ?>
