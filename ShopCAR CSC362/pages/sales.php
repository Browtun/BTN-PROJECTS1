<?php
include '../config/config.php';

// Query ข้อมูลการขาย
$sql = "SELECT s.*, c.First_Name, c.Last_Name, car.Model, car.Price,
        p.Payment_Amount, p.Payment_Method
        FROM sales s
        LEFT JOIN customers c ON s.Customer_ID = c.Customer_ID
        LEFT JOIN cars car ON s.Car_ID = car.Car_ID
        LEFT JOIN payments p ON s.Sale_ID = p.Sale_ID
        ORDER BY s.Sale_Date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายการขาย - Honda</title>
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

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            padding: 1rem;
            background: #f8f9fa;
        }

        .summary-card {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
        }

        .summary-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: #e11d3f;
            margin: 0.5rem 0;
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

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.875rem;
        }

        .status-paid {
            background: #28a745;
            color: white;
        }

        .status-pending {
            background: #ffc107;
            color: black;
        }

        .search-form {
            padding: 1rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .amount {
            font-weight: bold;
            color: #e11d3f;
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
                    <li><a href="sales.php" class="active">การขาย</a></li>
                    <li><a href="services.php">บริการ</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="table-container">
            <div class="table-header">
                <h2>รายการขาย</h2>
                <div class="actions">
                    <?php if ($user_role === "Admin"): ?>
                        <a href="sale_add.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            เพิ่มการขาย
                        </a>
                    <?php endif; ?>
                </div>

            </div>

            <div class="summary-cards">
                <div class="summary-card">
                    <i class="fas fa-chart-line fa-2x"></i>
                    <h3>ยอดขายรวม</h3>
                    <div class="summary-value">
                        <?php
                        $total_sales = 0;
                        $result_copy = $result;
                        while($row = $result_copy->fetch_assoc()) {
                            $total_sales += $row['Total_Amount'];
                        }
                        echo "฿" . number_format($total_sales, 2);
                        ?>
                    </div>
                </div>
                <div class="summary-card">
                    <i class="fas fa-car fa-2x"></i>
                    <h3>จำนวนรถที่ขาย</h3>
                    <div class="summary-value">
                        <?php echo $result->num_rows; ?> คัน
                    </div>
                </div>
                <!-- เพิ่มการ์ดสรุปอื่นๆ ตามต้องการ -->
            </div>

            <form class="search-form">
                <div class="form-group">
                    <input type="text" placeholder="ค้นหาลูกค้า...">
                </div>
                <div class="form-group">
                    <select>
                        <option value="">เลือกรุ่นรถ</option>
                        <option value="Civic">Civic</option>
                        <option value="City">City</option>
                        <option value="Accord">Accord</option>
                        <option value="CR-V">CR-V</option>
                    </select>
                </div>
                <div class="form-group">
                    <input type="date" placeholder="วันที่ขาย">
                </div>
            </form>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>รหัสการขาย</th>
                        <th>วันที่</th>
                        <th>ลูกค้า</th>
                        <th>รถยนต์</th>
                        <th>ราคาขาย</th>
                        <th>สถานะ</th>
                        <th>การจัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Reset pointer
                    $result->data_seek(0);
                    while($row = $result->fetch_assoc()): 
                    ?>
                        <tr>
                            <td><?php echo $row['Sale_ID']; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['Sale_Date'])); ?></td>
                            <td><?php echo $row['First_Name'] . ' ' . $row['Last_Name']; ?></td>
                            <td><?php echo $row['Model']; ?></td>
                            <td class="amount">฿<?php echo number_format($row['Total_Amount'], 2); ?></td>
                            <td>
                                <span class="status-badge <?php echo $row['Payment_Amount'] >= $row['Total_Amount'] ? 'status-paid' : 'status-pending'; ?>">
                                    <?php echo $row['Payment_Amount'] >= $row['Total_Amount'] ? 'ชำระแล้ว' : 'รอชำระ'; ?>
                                </span>
                            </td>
                            <td>
                                <a href="sale_view.php?id=<?php echo $row['Sale_ID']; ?>" class="btn btn-view">
                                    <i class="fas fa-eye"></i>
                                    ดูรายละเอียด
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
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