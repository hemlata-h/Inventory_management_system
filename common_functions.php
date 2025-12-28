<?php
include __DIR__ . '/config/db.php';

function get_product_pagging_list(){
    global $conn;
    $data = array(
       "status" => 0,
       "errors" => '',
       "pagging_list" => array()
    );
    $query = "SELECT PI.* ,SI.supplier_name, CI.category_name
                FROM products as PI
                LEFT JOIN suppliers as SI ON
                 SI.ID = PI.supplier_id AND SI.delete_flag = 0
                LEFT JOIN categories AS CI ON
                 CI.ID = PI.category_id AND CI.delete_flag = 0
                WHERE PI.delete_flag=0";
    $res = $conn->query($query);
    $pagg_list = array();
    if($res->num_rows){
        $i = 0;
        while($row = $res->fetch_assoc()){
            $pagg_list[$i] = $row;
            $i++;
        }
    }

    $data["pagging_list"] = $pagg_list;
    return $data;
}

function get_supplier_list(){
  global $conn;
    $data = array(
       "status" => 0,
       "errors" => '',
       "pagging_list" => array()
    );
    $query = "SELECT * 
                FROM suppliers WHERE delete_flag=0";
    $res = $conn->query($query);
    $pagg_list = array();
    if($res->num_rows){
        $i = 0;
        while($row = $res->fetch_assoc()){
            $pagg_list[$i] = $row;
            $i++;
        }
    }

    $data["pagging_list"] = $pagg_list;
    return $data;
}

function get_category_list(){
 global $conn;
    $data = array(
       "status" => 0,
       "errors" => '',
       "pagging_list" => array()
    );
    $query = "SELECT * 
                FROM categories WHERE delete_flag=0";
    $res = $conn->query($query);
    $pagg_list = array();
    if($res->num_rows){
        $i = 0;
        while($row = $res->fetch_assoc()){
            $pagg_list[$i] = $row;
            $i++;
        }
    }

    $data["pagging_list"] = $pagg_list;
    return $data;
}

function get_next_max_product_id(){
    global $conn;
    $data = array(
        "status"=> 0,
        "errors"=> "",
        "next_id" =>""
    );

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
        $data['next_id'] = $row['next_id'];
    }

    return $data;
    
}
?>
