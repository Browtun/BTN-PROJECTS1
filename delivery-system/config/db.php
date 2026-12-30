<?php
// config/db.php
$host = 'localhost';
$username = 'root';
$password = 'root';
$database = 'deliverysystem';

try {
    $conn = mysqli_connect($host, $username, $password, $database);
    mysqli_set_charset($conn, "utf8");
} catch (Exception $e) {
    die("Connection failed: " . mysqli_connect_error());
}
?>