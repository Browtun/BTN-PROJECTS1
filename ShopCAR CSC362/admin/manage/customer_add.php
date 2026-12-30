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

// ตรวจสอบว่าได้ส่งข้อมูลมาหรือยัง
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับค่าจากฟอร์ม
    $First_Name = mysqli_real_escape_string($conn, $_POST['First_Name']);
    $Last_Name = mysqli_real_escape_string($conn, $_POST['Last_Name']);
    $Email = mysqli_real_escape_string($conn, $_POST['Email']);
    $Phone_Number = mysqli_real_escape_string($conn, $_POST['Phone_Number']);
    $Address = mysqli_real_escape_string($conn, $_POST['Address']);

    // SQL สำหรับเพิ่มข้อมูลลูกค้าใหม่
    $sql = "INSERT INTO customers (First_Name, Last_Name, Email, Phone_Number, Address) 
            VALUES ('$First_Name', '$Last_Name', '$Email', '$Phone_Number', '$Address')";

    if ($conn->query($sql) === TRUE) {
        // เพิ่มข้อมูลสำเร็จ
        header("Location: customer_list.php");
        exit();
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มข้อมูลลูกค้า - Honda Admin</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .form-container {
            background: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            width: 500px;
            margin: 0 auto;
        }

        .form-container input {
            width: 100%;
            padding: 0.75rem;
            margin: 0.5rem 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .form-container button {
            padding: 0.75rem 1.5rem;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            width: 100%;
        }

        .form-container button:hover {
            background: #218838;
        }

        .btn-back {
            background: #007bff;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <?php include '../includes/sidebar.php'; ?>

    <div class="content-container">
        <div class="page-header">
            <h2>เพิ่มข้อมูลลูกค้า</h2>
            <a href="customer_list.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> กลับไปที่รายการลูกค้า
            </a>
        </div>

        <div class="form-container">
            <form action="customer_add.php" method="POST">
                <label for="First_Name">ชื่อ</label>
                <input type="text" name="First_Name" id="First_Name" required>

                <label for="Last_Name">นามสกุล</label>
                <input type="text" name="Last_Name" id="Last_Name" required>

                <label for="Email">อีเมล</label>
                <input type="Email" name="Email" id="Email" required>

                <label for="Phone_Number">เบอร์โทรศัพท์</label>
                <input type="tel" name="Phone_Number" id="Phone_Number" required>

                <label for="Address">ที่อยู่</label>
                <input type="text" name="Address" id="Address" required>

                <button type="submit">บันทึกข้อมูล</button>
            </form>
        </div>
    </div>
</body>
</html>
