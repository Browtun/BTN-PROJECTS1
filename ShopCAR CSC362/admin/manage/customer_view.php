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

// รับค่าพารามิเตอร์ id จาก URL
$customer_id = isset($_GET['id']) ? $_GET['id'] : die('ไม่พบข้อมูลลูกค้าที่ต้องการ');

// ดึงข้อมูลลูกค้าจากฐานข้อมูล
$sql = "SELECT * FROM customers WHERE Customer_ID = $customer_id";
$result = $conn->query($sql);

// ตรวจสอบว่าได้ข้อมูลลูกค้าหรือไม่
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    die('ไม่พบข้อมูลลูกค้าคุณต้องการ');
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายละเอียดลูกค้า - Honda Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }

        .content-container {
            padding: 2rem;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .customer-details {
            margin-top: 1rem;
        }

        .customer-details h3 {
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }

        .customer-details p {
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .btn-back {
            padding: 0.5rem 1rem;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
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
            <h2>รายละเอียดลูกค้า</h2>
            <a href="customer_list.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> กลับไปที่รายการลูกค้า
            </a>
        </div>

        <div class="customer-details">
            <h3><?php echo $row['First_Name'] . ' ' . $row['Last_Name']; ?> (รหัสลูกค้า: <?php echo $row['Customer_ID']; ?>)</h3>
            <p><strong>อีเมล:</strong> <?php echo $row['Email']; ?></p>
            <p><strong>เบอร์โทร:</strong> <?php echo $row['Phone_Number']; ?></p>
            <p><strong>ที่อยู่:</strong> <?php echo nl2br($row['Address']); ?></p>
            <p><strong>วันที่สมัคร:</strong> <?php echo date('d/m/Y', strtotime($row['Registration_Date'])); ?></p>
        </div>
    </div>
</body>
</html>
