<?php
include __DIR__ . '/config/db.php';
// include __DIR__ .'/cons.php';


class Encryption
{
	public $skey;
	public function __construct($skey = ENCRYPTION_KEY)
	{
		$this->skey = $skey;
	}
	public function safe_b64encode($string)
	{
		$data = base64_encode($string);
		$data = str_replace(array('+', '/', '='), array('-', '_', ''), $data);
		return $data;
	}
	public function safe_b64decode($string)
	{
		$data = str_replace(array('-', '_'), array('+', '/'), $string);
		$mod4 = strlen($data) % 4;
		if ($mod4) {
			$data .= substr('====', $mod4);
		}
		return base64_decode($data);
	}
	public function encode($value)
	{
		if (!$value) {
			return false;
		}
		/* $text = $value;
			  $iv_size = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB);
			  $iv = mcrypt_create_iv($iv_size, MCRYPT_RAND);*/
		$crypttext = openssl_encrypt($value, "AES-128-ECB", $this->skey);
		return trim($this->safe_b64encode($crypttext));
	}
	public function decode($value)
	{
		if (!$value) {
			return false;
		}
		$crypttext = $this->safe_b64decode($value);
		/*$iv_size = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB);
			  $iv = mcrypt_create_iv($iv_size, MCRYPT_RAND); */
		$decrypttext = openssl_decrypt($crypttext, "AES-128-ECB", $this->skey);
		return trim($decrypttext);
	}
}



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
