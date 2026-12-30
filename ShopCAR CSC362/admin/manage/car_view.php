<?php
session_start();
include '../../config/config.php';

// ตรวจสอบการล็อกอิน
if(!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

// รับค่าพารามิเตอร์ id จาก URL
$id = isset($_GET['id']) ? $_GET['id'] : die('ไม่พบข้อมูลที่ต้องการ');

// ดึงข้อมูลรถจากฐานข้อมูล
$sql = "SELECT * FROM cars WHERE Car_ID = $id";
$result = $conn->query($sql);

// ตรวจสอบว่าได้ข้อมูลรถยนต์หรือไม่
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    die('ไม่พบข้อมูลรถยนต์ที่คุณต้องการ');
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ดูรายละเอียดรถยนต์ - Honda Admin</title>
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

        .car-image {
            width: 100%;
            max-width: 600px;
            height: auto;
            object-fit: cover;
            border-radius: 4px;
        }

        .car-details {
            margin-top: 1rem;
        }

        .car-details h3 {
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }

        .car-details p {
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
            <h2>รายละเอียดรถยนต์</h2>
            <a href="cars.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> กลับไปที่รายการรถยนต์
            </a>
        </div>

        <div class="car-details">
            <img src="../../<?php echo $row['image_url'] ?? 'assets/images/no-image.jpg'; ?>" 
                 alt="<?php echo $row['Model']; ?>" class="car-image">
            
            <h3><?php echo $row['Model']; ?> (<?php echo $row['Year']; ?>)</h3>
            <p><strong>ราคา:</strong> ฿<?php echo number_format($row['Price'], 2); ?></p>
            <p><strong>ประเภทเชื้อเพลิง:</strong> <?php echo $row['fuel_type']; ?></p>
            <p><strong>การขับเคลื่อน:</strong> <?php echo $row['transmission']; ?></p>
            <p><strong>เครื่องยนต์:</strong> <?php echo $row['engine']; ?> ลิตร</p>
            <p><strong>สต็อก:</strong> <?php echo $row['Stock']; ?> คัน</p>
            <p><strong>รายละเอียดเพิ่มเติม:</strong> <?php echo nl2br($row['Description']); ?></p>
        </div>
    </div>
</body>
</html>
