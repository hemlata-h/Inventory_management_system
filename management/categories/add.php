<?php
include('../config/db.php');
include('../includes/header.php');

if ($_POST) {
    $name = $_POST['category'];
    $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (?)");
    $stmt->execute([$name]);
    header("Location: list.php");
}
?>

<h3>Add Category</h3>
<form method="post">
  <input type="text" name="category" class="form-control mb-2" required>
  <button class="btn btn-success">Save</button>
</form>

<?php include('../includes/footer.php'); ?>
