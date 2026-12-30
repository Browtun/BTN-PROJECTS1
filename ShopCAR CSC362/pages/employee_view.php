<?php
include '../config/config.php';

// Get the employee ID from the URL
$employee_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Query to get the employee's details
$sql = "SELECT e.*, 
            COUNT(s.Service_ID) as total_services,
            (SELECT COUNT(*) FROM services WHERE Employee_ID = e.Employee_ID 
             AND Service_Date >= DATE_SUB(NOW(), INTERVAL 30 DAY)) as monthly_services
        FROM employees e
        LEFT JOIN services s ON e.Employee_ID = s.Employee_ID
        WHERE e.Employee_ID = ?
        GROUP BY e.Employee_ID";

// Prepare and bind
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $employee = $result->fetch_assoc();
} else {
    echo "ไม่พบข้อมูลพนักงาน";
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อมูลพนักงาน - Honda</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .employee-detail-container {
            margin: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 2rem;
        }

        .employee-detail-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .employee-detail-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .stat-item {
            margin-bottom: 1rem;
            font-size: 1rem;
        }

        .stat-value {
            font-weight: bold;
            color: #e11d3f;
        }

        .employee-info {
            margin-bottom: 2rem;
        }

        .employee-info label {
            font-weight: 600;
        }

        .btn {
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            font-size: 1rem;
            background-color: #e11d3f;
            color: white;
        }

        .btn:hover {
            background-color: #d21b37;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <header>
        <div class="top-bar">
            <div class="logo">
                <img src="../assets/images/logo.png" alt="Honda Logo">
            </div>
            <nav>
                <ul>
                    <li><a href="home.php">หน้าหลัก</a></li>
                    <li><a href="cars.php">รถยนต์</a></li>
                    <li><a href="customers.php">ลูกค้า</a></li>
                    <li><a href="employees.php">พนักงาน</a></li>
                    <li><a href="payments.php">การชำระเงิน</a></li>
                    <li><a href="sales.php">การขาย</a></li>
                    <li><a href="services.php">บริการ</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="employee-detail-container">
            <div class="employee-detail-header">
                <h2>ข้อมูลพนักงาน: <?php echo $employee['First_Name'] . ' ' . $employee['Last_Name']; ?></h2>
                <a href="employees.php" class="btn">
                    <i class="fas fa-arrow-left"></i> กลับ
                </a>
            </div>

            <div class="employee-info">
                <div class="stat-item">
                    <label>รหัสพนักงาน:</label>
                    <span><?php echo $employee['Employee_ID']; ?></span>
                </div>
                <div class="stat-item">
                    <label>ชื่อ-นามสกุล:</label>
                    <span><?php echo $employee['First_Name'] . ' ' . $employee['Last_Name']; ?></span>
                </div>
                <div class="stat-item">
                    <label>ตำแหน่ง:</label>
                    <span><?php echo $employee['Position']; ?></span>
                </div>
                <div class="stat-item">
                    <label>เบอร์โทร:</label>
                    <span><?php echo $employee['phone']; ?></span>
                </div>
                <div class="stat-item">
                    <label>อีเมล:</label>
                    <span><?php echo $employee['email']; ?></span>
                </div>
                <div class="stat-item">
                    <label>รวมการให้บริการ:</label>
                    <span class="stat-value"><?php echo $employee['total_services']; ?> รายการ</span>
                </div>
                <div class="stat-item">
                    <label>บริการเดือนนี้:</label>
                    <span class="stat-value"><?php echo $employee['monthly_services']; ?> รายการ</span>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h4>เกี่ยวกับเรา</h4>
                <ul>
                    <li><a href="#">เกี่ยวกับ Honda</a></li>
                    <li><a href="#">ประวัติบริษัท</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>บริการ</h4>
                <ul>
                    <li><a href="#">จองทดลองขับ</a></li>
                    <li><a href="#">ซ่อมบำรุง</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>ติดต่อเรา</h4>
                <p>02-XXX-XXXX</p>
                <p>contact@honda.co.th</p>
            </div>
        </div>
        <div class="copyright">
            © 2024 Honda Thailand. สงวนลิขสิทธิ์
        </div>
    </footer>
</body>
</html>
