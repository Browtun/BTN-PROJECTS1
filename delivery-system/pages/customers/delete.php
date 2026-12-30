<?php
// pages/customers/delete.php
require_once '../../config/db.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // ตรวจสอบว่ามีการใช้งานในตาราง packages หรือไม่
    $check_sql = "SELECT * FROM packages WHERE CustomerID = '$id'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>
                alert('ไม่สามารถลบข้อมูลได้ เนื่องจากมีการใช้งานในระบบ');
                window.location.href = 'index.php';
              </script>";
    } else {
        // ลบข้อมูล
        $delete_sql = "DELETE FROM customers WHERE CustomerID = '$id'";
        if (mysqli_query($conn, $delete_sql)) {
            echo "<script>
                    alert('ลบข้อมูลสำเร็จ');