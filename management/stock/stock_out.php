<?php
include('../config/db.php');
include('../includes/header.php');

$products = $conn->query("SELECT * FROM products")->fetchAll();

if ($_POST) {
    $pid = $_POST['product'];
    $qty = $_POST['qty'];

    // Get current quantity
    $stmt = $conn->prepare("SELECT quantity FROM products WHERE id = ?");
    $stmt->execute([$pid]);
    $currentQty = $stmt->fetchColumn();

    if ($qty > $currentQty) {
        echo "<div class='alert alert-danger'>Not enough stock!</div>";
    } else {
        // Insert stock out record
        $conn->prepare("INSERT INTO stock_out (product_id, quantity) VALUES (?,?)")
             ->execute([$pid, $qty]);

        // Update product quantity
        $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?")
             ->execute([$qty, $pid]);

        echo "<div class='alert alert-success'>Stock removed successfully</div>";
    }
}
?>

<h3>Stock Out</h3>
<form method="post">
  <select name="product" class="form-control mb-2">
    <?php foreach($products as $p): ?>
      <option value="<?= $p['id'] ?>">
        <?= $p['product_name'] ?> (<?= $p['quantity'] ?> available)
      </option>
    <?php endforeach; ?>
  </select>

  <input type="number" name="qty" class="form-control mb-2" required>
  <button class="btn btn-danger">Remove Stock</button>
</form>

<?php include('../includes/footer.php'); ?>
