<?php
session_start();
include '../config/config.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับข้อมูลจากฟอร์ม
    $car_id = $_POST['car_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    try {
        // เริ่ม transaction
        $conn->begin_transaction();

        // 1. บันทึกข้อมูลลูกค้า
        $stmt = $conn->prepare("INSERT INTO customers (First_Name, Last_Name, Phone_Number, Email, Address) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $first_name, $last_name, $phone, $email, $address);
        $stmt->execute();
        $customer_id = $conn->insert_id;

        // 2. ดึงราคารถ
        $stmt = $conn->prepare("SELECT Price FROM cars WHERE Car_ID = ?");
        $stmt->bind_param("i", $car_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $car = $result->fetch_assoc();
        $total_amount = $car['Price'];

        // 3. บันทึกข้อมูลการขาย
        $sale_date = date('Y-m-d');
        $stmt = $conn->prepare("INSERT INTO sales (Customer_ID, Car_ID, Sale_Date, Total_Amount) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $customer_id, $car_id, $sale_date, $total_amount);
        $stmt->execute();

        // 4. อัพเดทจำนวนสต็อก
        $stmt = $conn->prepare("UPDATE cars SET Stock = Stock - 1 WHERE Car_ID = ? AND Stock > 0");
        $stmt->bind_param("i", $car_id);
        $stmt->execute();

        // ยืนยัน transaction
        $conn->commit();

        // แสดงข้อความสำเร็จและกลับไปหน้ารถ
        echo "<script>
                alert('บันทึกข้อมูลการสั่งซื้อเรียบร้อยแล้ว เจ้าหน้าที่จะติดต่อกลับไปเพื่อดำเนินการต่อไป');
                window.location.href = 'cars.php';
              </script>";

    } catch (Exception $e) {
        // หากเกิดข้อผิดพลาด ให้ rollback การทำงานทั้งหมด
        $conn->rollback();
        echo "<script>
                alert('เกิดข้อผิดพลาดในการบันทึกข้อมูล กรุณาลองใหม่อีกครั้ง');
                window.history.back();
              </script>";
    }
} else {
    // หากไม่ใช่การ POST ให้กลับไปหน้าหลัก
    header("Location: cars.php");
    exit;
}
?>