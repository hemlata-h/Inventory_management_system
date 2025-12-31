<?php
include_once __DIR__ . "/../../config/db.php";
include_once __DIR__ . "/../../common_functions.php";

if (isset($_POST['action']) && $_POST['action'] === 'add_product') {

    global $conn;

    $data = [
        "status" => 0,
        "errors" => []
    ];

    $infield = [];

    // Product name
    if (!isset($_POST['description']) || empty(trim($_POST['description']))) {
        $data['errors'][] = "Product Description is required.";
    } else {
        $infield['product_name'] = "'" . trim($_POST['description']) . "'";
    }

    // Category
    if (!isset($_POST['category']) || empty($_POST['category'])) {
        $data['errors'][] = "Product Category is required.";
    } else {
        $infield['category_id'] = (int) $_POST['category'];
    }

    // Supplier
    if (!isset($_POST['supplier']) || empty($_POST['supplier'])) {
        $data['errors'][] = "Product Supplier is required.";
    } else {
        $infield['supplier_id'] = (int) $_POST['supplier'];
    }

    // Quantity
    if (!isset($_POST['quantity']) || empty($_POST['quantity'])) {
        $data['errors'][] = "Product Quantity is required.";
    } elseif (!is_numeric($_POST['quantity'])) {
        $data['errors'][] = "Quantity must be numeric.";
    } else {
        $infield['quantity'] = (int) $_POST['quantity'];
    }

    // Price
    if (!isset($_POST['price']) || empty($_POST['price'])) {
        $data['errors'][] = "Product Price is required.";
    } elseif (!is_numeric($_POST['price'])) {
        $data['errors'][] = "Price must be numeric.";
    } else {
        $infield['price'] = (float) $_POST['price'];
    }

    // If no validation errors → insert
    if (empty($data['errors'])) {
        $next_sku = 1000;
        $query = "SELECT 
               COALESCE(
                (SELECT MIN(p1.product_sku)+1 
                FROM products AS p1 
                LEFT JOIN 
                products AS p2 ON 
                p2.product_sku = p1.product_sku+1 
                WHERE p1.product_sku >= 1000 && p2.product_sku IS NULL) , 1000) as next_id";
        $res = $conn->query($query);
        if ($res->num_rows) {
            $row = $res->fetch_assoc();
            $next_sku = $row['next_id'];

        }
        $infield['product_sku'] = $next_sku;

        $sql = "INSERT INTO products 
                (`" . implode("`, `", array_keys($infield)) . "`) VALUES (" . implode(", ", $infield) . ")";
        //  echo "<pre>";
        //  print_r($sql);
        //  die;
        $res = $conn->query($sql);
        if ($res) {
            $data["status"] = 1;
        } else {
            $data['errors'] = $conn->error;
        }
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}


if (isset($_POST['action']) && $_POST['action'] == 'delete_prod') {
    //     (
//     [action] => delete_prod
//     [product_id] => WFZRUEcyREJ6UnZaaE80ZndnU2d6UT09
// )
    $data = array(
        "status" => 0,
        "errors" => array()
    );
    $product_id = '';
    $Encryption = new Encryption();
    if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {
        $product_id = $Encryption->decode($_POST['product_id']);
    }
    $query = "UPDATE products SET delete_flag=1 WHERE id ='" . $product_id . "'";
    $res = $conn->query($query);
    if ($conn->error) {
        $data["errors"] = $conn->error;
    } else {
        $data["status"] = 1;
    }
    //   if ($conn->affected_rows > 0){
//     $data["status"] = 1;
//   }else{
//     $data["errors"] = $conn->error;
//   } 
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'get_prod_detail') {
    // echo "<pre>";
    // print_r($_POST);
    // die;
    $data = array(
        "status" => 0,
        "errors" => array(),
        "html" => ""
    );
    $product_id = '';
    $Encryption = new Encryption();
    if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {
        $product_id = $Encryption->decode($_POST['product_id']);
    }

    $query = "SELECT PI.* ,SI.supplier_name, CI.category_name
                FROM products as PI
                LEFT JOIN suppliers as SI ON
                 SI.ID = PI.supplier_id AND SI.delete_flag = 0
                LEFT JOIN categories AS CI ON
                 CI.ID = PI.category_id AND CI.delete_flag = 0
                WHERE PI.delete_flag=0 AND PI.id = '" . $product_id . "'";
    $res = $conn->query($query);
    if($res->num_rows){
      $row = $res->fetch_assoc();
    }    
    $category_data = get_category_list();
    $supplier_data = get_supplier_list();
   
    ob_start();
    ?>
     <form id="add_product_form">
            <input type="hidden" name="action" value="add_product">

            <div class="mb-3">
              <label class="form-label">Product ID</label>
              <input type="text" name="product_id" value="<?php echo $row['product_sku']; ?>" class="form-control validate[required]" disabled>
            </div>

            <div class="mb-3">
              <label class="form-label">Description</label>
              <input type="text" name="description" class="form-control validate[required]" value="<?php echo $row['product_name']; ?>">
            </div>

             <div class="mb-3">
              <label class="form-label">Category</label>
              <select name="category" class="form-select validate[required]">
                <option value="">Select Category</option>
                <?php 
                if(!empty($category_data['pagging_list'])){
                  foreach($category_data['pagging_list'] as $category_row){
                    ?>
                      <option value="<?php echo $category_row['id']; ?>" <?php echo $category_row['id'] == $row['category_id'] ? 'selected' : ''; ?>><?php echo $category_row['category_name']; ?></option>
                    <?php
                  }
                } 
                ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Supplier</label>
              <select name="supplier" class="form-select validate[required]">
                <option value="">Select Supplier</option>
                <?php 
                if(!empty($supplier_data['pagging_list'])){
                  foreach($supplier_data['pagging_list'] as $supplier_row){
                    ?>
                      <option value="<?php echo $supplier_row['id']; ?>" <?php echo $supplier_row['id'] == $row['supplier_id'] ? 'selected' : ''; ?>><?php echo $supplier_row['supplier_name']; ?></option>
                    <?php
                  }
                } 
                ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Quantity</label>
              <input type="number" name="quantity" class="form-control validate[required]" min="0" value="<?php echo $row['quantity']; ?>">
            </div>

            <div class="mb-3">
              <label class="form-label">Price (₹)</label>
              <input type="number" name="price" class="form-control validate[required]" step="0.01" value="<?php echo $row['price']; ?>">
            </div>

            <button type="submit" class="btn btn-success w-100">
              <i class="bi bi-plus-lg"></i> Add Product
            </button>

          </form>
    <?php
   if(empty($data['errors'])){
    $data['html'] = ob_get_clean();
    $data['status'] = 1;
   }
   
   header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}


?>