<?php
require_once '../../cons.php';
require_once '../../config/db.php';

if(isset($_POST) && $_POST['action'] == 'submit_login_form'){
    $data = [
        'status' => 0,
        'errors' => []
    ];
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Fixed validation logic
    if(empty($email) || empty($password)){
        $data['errors'][] = 'Email and password are required fields';
    }
    
    if(empty($data['errors'])){
        // Use prepared statements to prevent SQL injection
        $query = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if($res->num_rows > 0){
            $row = $res->fetch_assoc();
            if(password_verify($password, $row['password'])){
                $data['status'] = 1;
                $_SESSION['user_det']['user_id'] = $row['user_id'];
                // Consider starting a session here
            }else{
                $data['errors'][] = 'Invalid email or password';
            }
        }else{
            $data['errors'][] = 'Invalid email or password';
        }
        $stmt->close();
    }
    // echo "<pre>";
    // print_r($data);
    // die;
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

?>