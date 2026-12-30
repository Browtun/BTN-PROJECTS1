<?php
session_start();
include '../config/config.php';

// ตรวจสอบว่าผู้ใช้มีสิทธิ์หรือไม่ (เฉพาะ admin)
if ($_SESSION['role'] !== 'admin') {
    // ถ้าไม่ใช่ admin ให้กลับไปที่หน้าอื่น
    header('Location: employees.php');
    exit();
}

// รับ ID พนักงานที่ต้องการลบ
if (isset($_GET['id'])) {
    $employee_id = $_GET['id'];

    // ลบข้อมูลในตาราง services ที่อ้างอิงถึงพนักงาน
    $sql = "DELETE FROM services WHERE Employee_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();

    // ลบข้อมูลพนักงานในตาราง employees
    $sql = "DELETE FROM employees WHERE Employee_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $employee_id);

    if ($stmt->execute()) {
        // ถ้าลบสำเร็จ ให้กลับไปที่หน้าแสดงข้อมูลพนักงาน
        header('Location: employees.php');
        exit();
    } else {
        echo "เกิดข้อผิดพลาดในการลบข้อมูล: " . $conn->error;
    }
} else {
    echo "ไม่พบข้อมูลพนักงานที่จะลบ.";
}
?>
