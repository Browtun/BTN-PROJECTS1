<?php
session_start();
include '../../config/config.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

// ตรวจสอบว่าแบบฟอร์มถูกส่งมาหรือไม่
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับข้อมูลจากแบบฟอร์ม
    $employee_name = $_POST['employee_name'];
    $position = $_POST['position'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $salary = $_POST['salary'];

    // ตรวจสอบข้อมูลที่กรอกเข้ามา
    if (empty($employee_name) || empty($position) || empty($phone) || empty($email) || empty($salary)) {
        $error_message = "กรุณากรอกข้อมูลให้ครบถ้วน";
    } else {
        // SQL สำหรับเพิ่มข้อมูลพนักงาน
        $sql = "INSERT INTO employees (employee_name, position, phone, email, salary) 
        VALUES ('$employee_name', '$position', '$phone', '$email', '$salary')";

        if ($conn->query($sql) === TRUE) {
            // ถ้าข้อมูลถูกเพิ่มสำเร็จ
            echo "บันทึกข้อมูลสำเร็จ";
        } else {
            // ถ้ามีข้อผิดพลาดใน SQL
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}


?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มข้อมูลพนักงาน - Honda Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Sarabun', sans-serif;
        }

        .content-container {
            padding: 2rem;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .form-container {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .form-container input,
        .form-container select {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1rem;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .form-container button {
            background: #28a745;
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 4px;
            border: none;
            width: 100%;
        }

        .error-message {
            color: #dc3545;
            margin-bottom: 1rem;
        }

        .back-link {
            margin-top: 1rem;
            display: inline-block;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>
    <?php include '../includes/sidebar.php'; ?>

    <div class="content-container">
        <div class="page-header">
            <h2>เพิ่มข้อมูลพนักงานใหม่</h2>
        </div>

        <div class="form-container">
            <?php if (isset($error_message)): ?>
                <div class="error-message"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <form action="employee_add.php" method="POST">
                <label for="employee_name">ชื่อพนักงาน:</label>
                <input type="text" name="employee_name" id="employee_name" placeholder="กรอกชื่อพนักงาน" required>

                <label for="position">ตำแหน่ง:</label>
                <input type="text" name="position" id="position" placeholder="กรอกตำแหน่ง" required>

                <label for="phone">เบอร์โทรศัพท์:</label>
                <input type="text" name="phone" id="phone" placeholder="กรอกเบอร์โทรศัพท์" required>

                <label for="email">อีเมล:</label>
                <input type="email" name="email" id="email" placeholder="กรอกอีเมล" required>

                <label for="salary">เงินเดือน:</label>
                <input type="number" name="salary" id="salary" placeholder="กรอกเงินเดือน" required>

                <button type="submit">บันทึกข้อมูล</button>
            </form>

            <a href="employees.php" class="back-link">กลับไปหน้ารายการพนักงาน</a>
        </div>
    </div>
</body>
</html>
