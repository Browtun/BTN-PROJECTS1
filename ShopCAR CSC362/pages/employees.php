<?php
session_start();
include '../config/config.php';

// Query ข้อมูลพนักงาน พร้อมกับเงินเดือน
$sql = "SELECT e.*, 
        COUNT(s.Service_ID) as total_services,
        (SELECT COUNT(*) FROM services WHERE Employee_ID = e.Employee_ID 
         AND Service_Date >= DATE_SUB(NOW(), INTERVAL 30 DAY)) as monthly_services,
        e.Salary  -- เพิ่มเงินเดือนที่ดึงจากฟิลด์ Salary
        FROM employees e
        LEFT JOIN services s ON e.Employee_ID = s.Employee_ID
        GROUP BY e.Employee_ID
        ORDER BY e.Employee_ID DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อมูลพนักงาน - Honda</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Add styling here */
        .employee-actions {
            background: linear-gradient(to right, #1a1a1a, #e11d3f);
            padding: 1rem 2rem;
            margin-bottom: 1rem;
        }

        .employee-add-btn {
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

        .employee-add-btn:hover {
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

        /* Style for other elements like tables, etc. */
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
                    <li><a href="employees.php" class="active">พนักงาน</a></li>
                    <li><a href="payments.php">การชำระเงิน</a></li>
                    <li><a href="sales.php">การขาย</a></li>
                    <li><a href="services.php">บริการ</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <!-- Add "Add Employee" Button for Admin Users -->
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <div class="employee-actions">
                <a href="employee_add.php" class="employee-add-btn">
                    <i class="fas fa-plus"></i>
                    เพิ่มพนักงานใหม่
                </a>
            </div>
        <?php endif; ?>

        <!-- Table displaying employee details -->
        <table class="data-table">
            <thead>
                <tr>
                    <th>รหัสพนักงาน</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>ตำแหน่ง</th>
                    <th>เบอร์โทร</th>
                    <th>เงินเดือน</th> <!-- เพิ่มคอลัมน์เงินเดือน -->
                    <th>สถิติการให้บริการ</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['Employee_ID']; ?></td>
                            <td><?php echo $row['First_Name'] . ' ' . $row['Last_Name']; ?></td>
                            <td>
                                <span class="position-badge">
                                    <?php echo $row['Position']; ?>
                                </span>
                            </td>
                            <td><?php echo $row['phone']; ?></td>
                            <td><?php echo number_format($row['Salary'], 2); ?> บาท</td> <!-- แสดงเงินเดือน -->
                            <td>
                                <div class="employee-stats">
                                    <div class="stat-item">
                                        <i class="fas fa-tools"></i>
                                        <span>รวม: </span>
                                        <span class="stat-value"><?php echo $row['total_services']; ?></span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-calendar"></i>
                                        <span>เดือนนี้: </span>
                                        <span class="stat-value"><?php echo $row['monthly_services']; ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="employee_view.php?id=<?php echo $row['Employee_ID']; ?>" class="btn view-btn">
                                        <i class="fas fa-eye"></i> ดูข้อมูล
                                    </a>
                                    <a href="employee_edit.php?id=<?php echo $row['Employee_ID']; ?>" class="btn edit-btn">
                                        <i class="fas fa-edit"></i> แก้ไขข้อมูล
                                    </a>
                                    <a href="employee_delete.php?id=<?php echo $row['Employee_ID']; ?>" class="btn delete-btn">
                                        <i class="fas fa-trash-alt"></i> ลบข้อมูล
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">ไม่พบข้อมูลพนักงาน</td>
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
