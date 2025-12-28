<?php
include_once __DIR__ ."/../../config/db.php";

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
        if($res->num_rows){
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
        if($res){
            $data["status"] = 1;
        }else{
            $data['errors'] = $conn->error;
        }
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}


?>