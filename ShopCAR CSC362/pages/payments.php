<?php
include '../config/config.php';
$user_role = "User"; // หรือ "Admin"

// Query ข้อมูลการชำระเงิน
$sql = "SELECT p.*, s.Sale_Date, c.First_Name, c.Last_Name, car.Model 
        FROM payments p
        LEFT JOIN sales s ON p.Sale_ID = s.Sale_ID
        LEFT JOIN customers c ON s.Customer_ID = c.Customer_ID
        LEFT JOIN cars car ON s.Car_ID = car.Car_ID
        ORDER BY p.Payment_Date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายการชำระเงิน - Honda</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .table-container {
            margin: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .table-header {
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th,
        .data-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .data-table th {
            background: #f8f9fa;
            font-weight: 500;
        }

        .data-table tr:hover {
            background: #f8f9fa;
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 4px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: #e11d3f;
            color: white;
        }

        .btn-view {
            background: #17a2b8;
            color: white;
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.875rem;
        }

        .status-success {
            background: #28a745;
            color: white;
        }

        .status-pending {
            background: #ffc107;
            color: black;
        }

        .amount {
            font-weight: bold;
            color: #e11d3f;
        }

        .search-section {
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }

        .search-form {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .form-group {
            flex: 1;
        }

        .form-control {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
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
                    <li><a href="payments.php" class="active">การชำระเงิน</a></li>
                    <li><a href="sales.php">การขาย</a></li>
                    <li><a href="services.php">บริการ</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="table-container">
            <div class="table-header">
                <h2>รายการชำระเงิน</h2>
                <div class="actions">
                    <?php if ($user_role === "Admin"): // แสดงเฉพาะผู้ใช้งานที่เป็น Admin ?>
                        <a href="payment_add.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            เพิ่มการชำระเงิน
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="search-section">
                <form class="search-form">
                    <div class="form-group">
                        <input type="text" class="form-control" placeholder="ค้นหาจากชื่อลูกค้า...">
                    </div>
                    <div class="form-group">
                        <select class="form-control">
                            <option value="">วิธีการชำระเงินทั้งหมด</option>
                            <option value="Cash">เงินสด</option>
                            <option value="Credit">บัตรเครดิต</option>
                            <option value="Transfer">โอนเงิน</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <input type="date" class="form-control" placeholder="วันที่ชำระเงิน">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                        ค้นหา
                    </button>
                </form>
            </div>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>รหัสชำระเงิน</th>
                        <th>วันที่ชำระ</th>
                        <th>ลูกค้า</th>
                        <th>รถยนต์</th>
                        <th>จำนวนเงิน</th>
                        <th>วิธีชำระเงิน</th>
                        <th>สถานะ</th>
                        <th>การจัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['Payment_ID']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['Payment_Date'])); ?></td>
                                <td><?php echo $row['First_Name'] . ' ' . $row['Last_Name']; ?></td>
                                <td><?php echo $row['Model']; ?></td>
                                <td class="amount">฿<?php echo number_format($row['Payment_Amount'], 2); ?></td>
                                <td><?php echo $row['Payment_Method']; ?></td>
                                <td>
                                    <span class="status-badge status-success">
                                        ชำระแล้ว
                                    </span>
                                </td>
                                <td>
                                    <a href="payment_view.php?id=<?php echo $row['Payment_ID']; ?>" class="btn btn-view">
                                        <i class="fas fa-eye"></i>
                                        ดูรายละเอียด
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align: center;">ไม่พบข้อมูลการชำระเงิน</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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