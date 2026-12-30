<?php
include '../config/config.php';

// Check if customer ID is provided
if (isset($_GET['id'])) {
    $customer_id = $_GET['id'];

    // Query to fetch customer details
    $sql = "SELECT c.*, 
            COUNT(s.Sale_ID) as total_purchases,
            SUM(s.Total_Amount) as total_spent
            FROM customers c
            LEFT JOIN sales s ON c.Customer_ID = s.Customer_ID
            WHERE c.Customer_ID = ?
            GROUP BY c.Customer_ID";
    
    // Prepare and execute query
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if customer exists
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "ไม่พบข้อมูลลูกค้า";
        exit;
    }
} else {
    echo "รหัสลูกค้าไม่ถูกต้อง";
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อมูลลูกค้า - Honda</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .customer-details {
            margin: 2rem;
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .customer-details h2 {
            margin-bottom: 1rem;
            color: #e11d3f;
        }

        .customer-info {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .customer-info .info {
            font-weight: bold;
            color: #333;
        }

        .back-btn {
            margin-top: 1.5rem;
            padding: 0.5rem 1.5rem;
            background-color: #e11d3f;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-btn:hover {
            background-color: #d21b37;
        }

        .total-purchases {
            font-weight: bold;
            color: #28a745;
        }

        .total-spent {
            font-weight: bold;
            color: #e11d3f;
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
        <div class="customer-details">
            <h2>ข้อมูลลูกค้า: <?php echo $row['First_Name'] . ' ' . $row['Last_Name']; ?></h2>
            
            <div class="customer-info">
                <div><span class="info">รหัสลูกค้า:</span> <?php echo $row['Customer_ID']; ?></div>
                <div><span class="info">ชื่อ-นามสกุล:</span> <?php echo $row['First_Name'] . ' ' . $row['Last_Name']; ?></div>
                <div><span class="info">เบอร์โทร:</span> <?php echo $row['Phone_Number']; ?></div>
                <div><span class="info">อีเมล:</span> <?php echo $row['Email']; ?></div>
                <div><span class="info">จำนวนการซื้อ:</span> 
                    <?php echo $row['total_purchases'] > 0 ? $row['total_purchases'] . ' รายการ' : 'ไม่มีการซื้อ'; ?>
                </div>
                <div><span class="info">ยอดซื้อรวม:</span> 
                    <?php echo $row['total_spent'] ? number_format($row['total_spent'], 2) . ' บาท' : '-'; ?>
                </div>
            </div>

            <a href="customers.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> กลับไปหน้าลูกค้า
            </a>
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
