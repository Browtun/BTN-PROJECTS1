<?php
include '../config/config.php';

// Query ข้อมูลลูกค้า
$sql = "SELECT c.*, 
        COUNT(s.Sale_ID) as total_purchases,
        SUM(s.Total_Amount) as total_spent
        FROM customers c
        LEFT JOIN sales s ON c.Customer_ID = s.Customer_ID
        GROUP BY c.Customer_ID
        ORDER BY c.Customer_ID DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อมูลลูกค้า - Honda</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .customer-actions {
            background: linear-gradient(to right, #1a1a1a, #e11d3f);
            padding: 1rem 2rem;
            margin-bottom: 1rem;
        }

        .customer-add-btn {
            background: #28a745;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }

        .customer-add-btn:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .action-btns {
            display: flex;
            gap: 1rem;
        }

        .action-btn {
            padding: 0.5rem 1rem;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            text-align: center;
            transition: all 0.3s;
        }

        .view-btn {
            background: #007bff;
        }

        .view-btn:hover {
            background: #0056b3;
        }

        .delete-btn {
            background: #e11d3f;
        }

        .delete-btn:hover {
            background: #c41835;
        }

        .edit-btn {
            background: #ffc107;
        }

        .edit-btn:hover {
            background: #e0a800;
        }

        .search-box {
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 300px;
        }

        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.875rem;
            background: #28a745;
            color: white;
        }

        .total-amount {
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
                    <li><a href="customers.php" class="active">ลูกค้า</a></li>
                    <li><a href="employees.php">พนักงาน</a></li>
                    <li><a href="payments.php">การชำระเงิน</a></li>
                    <li><a href="sales.php">การขาย</a></li>
                    <li><a href="services.php">บริการ</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <!-- ปุ่มเพิ่มลูกค้าใหม่ -->
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <div class="customer-actions">
                <a href="customer_add.php" class="customer-add-btn">
                    <i class="fas fa-plus"></i>
                    เพิ่มลูกค้าใหม่
                </a>
            </div>
        <?php endif; ?>

        <table class="data-table">
            <thead>
                <tr>
                    <th>รหัสลูกค้า</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>เบอร์โทร</th>
                    <th>อีเมล</th>
                    <th>จำนวนการซื้อ</th>
                    <th>ยอดซื้อรวม</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['Customer_ID']; ?></td>
                            <td><?php echo $row['First_Name'] . ' ' . $row['Last_Name']; ?></td>
                            <td><?php echo $row['Phone_Number']; ?></td>
                            <td><?php echo $row['Email']; ?></td>
                            <td>
                                <?php if($row['total_purchases'] > 0): ?>
                                    <span class="status-badge">
                                        <?php echo $row['total_purchases']; ?> รายการ
                                    </span>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="total-amount">
                                <?php echo $row['total_spent'] ? number_format($row['total_spent'], 2) . ' บาท' : '-'; ?>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <!-- ปุ่มดูข้อมูลลูกค้า -->
                                    <a href="customer_view.php?id=<?php echo $row['Customer_ID']; ?>" class="btn view-btn">
                                        <i class="fas fa-eye"></i> ดูข้อมูล
                                    </a>
                                    <?php if ($_SESSION['role'] === 'admin'): ?>
                                        <!-- ปุ่มแก้ไขข้อมูลลูกค้า -->
                                        <a href="customer_edit.php?id=<?php echo $row['Customer_ID']; ?>" class="btn edit-btn">
                                            <i class="fas fa-edit"></i> แก้ไขข้อมูล
                                        </a>
                                        <!-- ปุ่มลบข้อมูลลูกค้า -->
                                        <a href="customer_delete.php?id=<?php echo $row['Customer_ID']; ?>" class="btn delete-btn" onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบข้อมูลลูกค้ารายนี้?');">
                                            <i class="fas fa-trash-alt"></i> ลบข้อมูล
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">ไม่พบข้อมูลลูกค้า</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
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
