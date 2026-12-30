<?php
$host = "localhost";
$user = "root";
$pass = "root";
$db = "shophonda";

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8");
    
    if ($conn->connect_error) {
        die("การเชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
    }
} catch (Exception $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
