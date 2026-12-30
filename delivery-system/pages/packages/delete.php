<?php
// pages/packages/delete.php
require_once '../../config/db.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // ตรวจสอบว่ามีการใช้งานในตาราง shipments หรือไม่
    $check_sql = "SELECT * FROM shipments WHERE PackageID = '$id'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>
                alert('ไม่สามารถลบข้อมูลได้ เนื่องจากพัสดุนี้มีการจัดส่งแล้ว');
                window.location.href = 'index.php';
              </script>";
    } else {
        // ลบข้อมูล
        $delete_sql = "DELETE FROM packages WHERE PackageID = '$id'";
        if (mysqli_query($conn, $delete_sql)) {
            echo "<script>
                    alert('ลบข้อมูลพัสดุสำเร็จ');
                    window.location.href = 'index.php';
                  </script>";
        } else {
            echo "<script>
                    alert('เกิดข้อผิดพลาด: " . mysqli_error($conn) . "');
                    window.location.href = 'index.php';
                  </script>";
        }
    }
} else {
    header('Location: index.php');
}
?>