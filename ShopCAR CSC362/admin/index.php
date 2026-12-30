<?php
session_start();
include '../config/database.php';

// ตรวจสอบการล็อกอิน
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Honda</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Sarabun', sans-serif;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: #1a1a1a;
            color: white;
            padding: 1rem;
        }

        .logo {
            text-align: center;
            padding: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .logo img {
            max-width: 150px;
        }

        .menu {
            margin-top: 2rem;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 0.5rem;
            transition: background 0.3s;
        }

        .menu-item:hover {
            background: #e11d3f;
        }

        .menu-item i {
            margin-right: 0.75rem;
            width: 20px;
            text-align: center;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 2rem;
            background: #f4f6f9;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .welcome {
            font-size: 1.5rem;
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .dashboard-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .dashboard-card h3 {
            color: #666;
            margin-bottom: 0.5rem;
        }

        .dashboard-card .value {
            font-size: 2rem;
            color: #e11d3f;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <img src="../assets/images/logo.png" alt="Honda Logo">
            </div>
            <div class="menu">
                <a href="index.php" class="menu-item">
                    <i class="fas fa-home"></i>
                    <span>แดชบอร์ด</span>
                </a>
                <a href="manage/cars.php" class="menu-item">
                    <i class="fas fa-car"></i>
                    <span>จัดการรถยนต์</span>
                </a>
                <a href="manage/customers.php" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span>จัดการลูกค้า</span>
                </a>
                <a href="manage/employees.php" class="menu-item">
                    <i class="fas fa-user-tie"></i>
                    <span>จัดการพนักงาน</span>
                </a>
                <a href="manage/sales.php" class="menu-item">
                    <i class="fas fa-shopping-cart"></i>
                    <span>การขาย</span>
                </a>
                <a href="manage/payments.php" class="menu-item">
                    <i class="fas fa-credit-card"></i>
                    <span>การชำระเงิน</span>
                </a>
                <a href="manage/services.php" class="menu-item">
                    <i class="fas fa-tools"></i>
                    <span>บริการ</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="welcome">ยินดีต้อนรับสู่ระบบจัดการ Honda</div>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    ออกจากระบบ
                </a>
            </div>

            <!-- Dashboard Cards -->
            <div class="dashboard-grid">
                <?php
                // จำนวนรถทั้งหมด
                $cars_sql = "SELECT COUNT(*) as total FROM cars";
                $cars_result = $conn->query($cars_sql);
                $cars_count = $cars_result->fetch_assoc()['total'];
                
                // จำนวนลูกค้า
                $customers_sql = "SELECT COUNT(*) as total FROM customers";
                $customers_result = $conn->query($customers_sql);
                $customers_count = $customers_result->fetch_assoc()['total'];
                
                // จำนวนการขาย
                $sales_sql = "SELECT COUNT(*) as total FROM sales";
                $sales_result = $conn->query($sales_sql);
                $sales_count = $sales_result->fetch_assoc()['total'];
                ?>

                <div class="dashboard-card">
                    <h3>จำนวนรถทั้งหมด</h3>
                    <div class="value"><?php echo $cars_count; ?></div>
                </div>
                <div class="dashboard-card">
                    <h3>จำนวนลูกค้า</h3>
                    <div class="value"><?php echo $customers_count; ?></div>
                </div>
                <div class="dashboard-card">
                    <h3>จำนวนการขาย</h3>
                    <div class="value"><?php echo $sales_count; ?></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>