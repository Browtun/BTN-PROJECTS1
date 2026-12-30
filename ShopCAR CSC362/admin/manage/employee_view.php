<?php
session_start();
include '../../config/config.php';

// ตรวจสอบการล็อกอิน
if(!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

// รับค่าพารามิเตอร์ id จาก URL
$id = isset($_GET['id']) ? $_GET['id'] : die('ไม่พบข้อมูลพนักงานที่ต้องการ');

// ดึงข้อมูลพนักงานจากฐานข้อมูล
$sql = "SELECT * FROM employees WHERE Employee_ID = $id";
$result = $conn->query($sql);

// ตรวจสอบว่าได้ข้อมูลพนักงานหรือไม่
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    die('ไม่พบข้อมูลพนักงานที่คุณต้องการ');
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ดูรายละเอียดพนักงาน - Honda Admin</title>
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

        .employee-image {
            width: 100%;
            max-width: 200px;
            height: auto;
            object-fit: cover;
            border-radius: 4px;
        }

        .employee-details {
            margin-top: 1rem;
        }

        .employee-details h3 {
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }

        .employee-details p {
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
            <h2>รายละเอียดพนักงาน</h2>
            <a href="employee_list.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> กลับไปที่รายการพนักงาน
            </a>
        </div>

        <div class="employee-details">
            <h3><?php echo $row['employee_name']; ?></h3>
            <p><strong>ตำแหน่ง:</strong> <?php echo $row['Position']; ?></p>
            <p><strong>เบอร์โทร:</strong> <?php echo $row['Phone_Number']; ?></p>
            <p><strong>อีเมล:</strong> <?php echo $row['email']; ?></p>
            <p><strong>เงินเดือน:</strong> ฿<?php echo number_format($row['salary'], 2); ?></p>
        </div>
    </div>
</body>
</html>
