<?php
session_start();
include '../config/config.php';

$sql = "SELECT * FROM cars ORDER BY Car_ID DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รถยนต์ - Honda Thailand</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .car-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            padding: 2rem;
        }

        .car-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .car-card:hover {
            transform: translateY(-5px);
        }

        .car-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .car-content {
            padding: 1.5rem;
        }

        .car-title {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .car-price {
            color: #e11d3f;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 1rem 0;
        }

        .car-specs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.5rem;
            margin: 1rem 0;
            font-size: 0.9rem;
        }

        .spec-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .spec-item i {
            color: #666;
            width: 20px;
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #e11d3f;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s;
            text-align: center;
        }

        .btn:hover {
            background: #c41835;
        }

        .admin-controls {
            background: linear-gradient(to right, #1a1a1a, #e11d3f);
            padding: 1rem 2rem;
            margin-bottom: 1rem;
        }

        .admin-add-btn {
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

        .admin-add-btn:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .car-actions {
            display: flex;
            gap: 0.5rem;
            padding: 1rem;
            border-top: 1px solid #eee;
            justify-content: center;
        }

        .btn-edit {
            background: #ffc107;
            color: black;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-edit:hover, .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .stock-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .in-stock {
            background: #28a745;
            color: white;
        }

        .low-stock {
            background: #ffc107;
            color: black;
        }

        .out-of-stock {
            background: #dc3545;
            color: white;
        }

        .search-section {
            background: #f8f9fa;
            padding: 2rem;
            margin-bottom: 1rem;
        }

        .search-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .search-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            align-items: end;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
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
                    <li><a href="index.php" class="active">หน้าหลัก</a></li>
                    <li><a href="cars.php">รถยนต์</a></li>

                    <!-- เช็คสถานะว่าเป็น admin หรือ customer -->
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
                        <li><a href="customers.php">ลูกค้า</a></li>
                        <li><a href="employees.php">พนักงาน</a></li>
                        <li><a href="payments.php">การชำระเงิน</a></li>
                        <li><a href="sales.php">การขาย</a></li>
                    <?php } ?>

                    <li><a href="services.php">บริการ</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <div class="admin-controls">
                <a href="car_add.php" class="admin-add-btn">
                    <i class="fas fa-plus"></i> เพิ่มรถยนต์ใหม่
                </a>
            </div>
        <?php endif; ?>

        <section class="search-section">
            <div class="search-container">
                <h2>ค้นหารถยนต์</h2>
                <form class="search-form">
                    <div class="form-group">
                        <label>รุ่น</label>
                        <select class="form-control" name="model">
                            <option value="">ทั้งหมด</option>
                            <option value="Civic">Civic</option>
                            <option value="City">City</option>
                            <option value="Accord">Accord</option>
                            <option value="CR-V">CR-V</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>ช่วงราคา</label>
                        <select class="form-control" name="price_range">
                            <option value="">ทั้งหมด</option>
                            <option value="500000-800000">500,000 - 800,000</option>
                            <option value="800001-1000000">800,001 - 1,000,000</option>
                            <option value="1000001-1500000">1,000,001 - 1,500,000</option>
                            <option value="1500001">1,500,001 ขึ้นไป</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>ประเภทเชื้อเพลิง</label>
                        <select class="form-control" name="fuel_type">
                            <option value="">ทั้งหมด</option>
                            <option value="Petrol">เบนซิน</option>
                            <option value="Hybrid">ไฮบริด</option>
                            <option value="Diesel">ดีเซล</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn">ค้นหา</button>
                    </div>
                </form>
            </div>
        </section>

        <div class="car-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="car-card">
                        <img src="../<?php echo $row['image_url'] ?? 'assets/images/cars/default.jpg'; ?>" 
                             alt="<?php echo $row['Model']; ?>" 
                             class="car-image">
                        <div class="car-content">
                            <h3 class="car-title"><?php echo $row['Model']; ?></h3>
                            <div class="car-specs">
                                <div class="spec-item">
                                    <i class="fas fa-calendar"></i>
                                    <span><?php echo $row['Year']; ?></span>
                                </div>
                                <div class="spec-item">
                                    <i class="fas fa-gas-pump"></i>
                                    <span><?php echo $row['fuel_type']; ?></span>
                                </div>
                                <div class="spec-item">
                                    <i class="fas fa-cog"></i>
                                    <span><?php echo $row['transmission']; ?></span>
                                </div>
                                <div class="spec-item">
                                    <i class="fas fa-engine"></i>
                                    <span><?php echo $row['engine']; ?></span>
                                </div>
                            </div>
                            <div class="car-price">฿<?php echo number_format($row['Price'], 2); ?></div>
                            <?php
                            $stockClass = '';
                            $stockText = '';
                            if ($row['Stock'] > 5) {
                                $stockClass = 'in-stock';
                                $stockText = 'มีสินค้า';
                            } elseif ($row['Stock'] > 0) {
                                $stockClass = 'low-stock';
                                $stockText = 'เหลือ ' . $row['Stock'] . ' คัน';
                            } else {
                                $stockClass = 'out-of-stock';
                                $stockText = 'หมด';
                            }
                            ?>
                            <div class="stock-badge <?php echo $stockClass; ?>">
                                <?php echo $stockText; ?>
                            </div>
                            <a href="car_details.php?id=<?php echo $row['Car_ID']; ?>" class="btn">ดูรายละเอียด</a>
                            
                            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                <div class="car-actions">
                                    <a href="car_edit.php?id=<?php echo $row['Car_ID']; ?>" 
                                       class="btn btn-edit">
                                        <i class="fas fa-edit"></i> แก้ไข
                                    </a>
                                    <button onclick="deleteCar(<?php echo $row['Car_ID']; ?>)" 
                                            class="btn btn-delete">
                                        <i class="fas fa-trash"></i> ลบ
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>ไม่พบข้อมูลรถยนต์</p>
            <?php endif; ?>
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

    <script>
    function deleteCar(id) {
        if(confirm('คุณต้องการลบข้อมูลรถยนต์นี้ใช่หรือไม่?')) {
            window.location.href = `car_delete.php?id=${id}`;
        }
    }
    </script>
</body>
</html>