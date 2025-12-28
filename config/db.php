<?php
include_once  __DIR__ . '/../cons.php';

$host   = HOST;
$dbname = DB_NAME;
$user   = USER;
$pass   = ""; 

$conn = new mysqli($host, $user, $pass, $dbname);


if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


$conn->set_charset("utf8mb4");

?>
