<?php
session_start();
include '../config/config.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_GET['id'])) {
    header("Location: cars.php");
    exit;
}

$car_id = $_GET['id'];

// ตรวจสอบการเชื่อมต่อฐานข้อมูล
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ดึงข้อมูลรายละเอียดของรถยนต์
$stmt = $conn->prepare("SELECT * FROM cars WHERE Car_ID = ?");
if ($stmt === false) {
    die('Error preparing SQL query: ' . $conn->error);
}
$stmt->bind_param("i", $car_id);
$stmt->execute();
$result = $stmt->get_result();
$car = $result->fetch_assoc();

if (!$car) {
    header("Location: cars.php");
    exit;
}

// ถ้ามีการ POST form สำหรับการสั่งซื้อ
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    try {
        $conn->begin_transaction();

        // ข้อมูลการสั่งซื้อ
        $user_id = $_SESSION['user_id'];
        $payment_method = $_POST['payment_method'];
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $phone_number = $_POST['phone_number'];
        $email = $_POST['email'];
        $address = $_POST['address'];

        // บันทึกข้อมูลลูกค้า
        $stmt = $conn->prepare("INSERT INTO customers (First_Name, Last_Name, Phone_Number, Email, Address) VALUES (?, ?, ?, ?, ?)");
        if ($stmt === false) {
            die('Error preparing SQL query for customers: ' . $conn->error);
        }
        $stmt->bind_param("sssss", $first_name, $last_name, $phone_number, $email, $address);
        if (!$stmt->execute()) {
            die('Error executing query for customers: ' . $stmt->error);
        }
        $customer_id = $conn->insert_id;  // Get the last inserted customer ID

        // บันทึกข้อมูลการขาย
        $sale_date = date('Y-m-d');
        $stmt = $conn->prepare("INSERT INTO sales (Customer_ID, Car_ID, Sale_Date, Total_Amount) VALUES (?, ?, ?, ?)");
        if ($stmt === false) {
            die('Error preparing SQL query for sales: ' . $conn->error);
        }
        $stmt->bind_param("iiss", $customer_id, $car_id, $sale_date, $car['Price']);
        if (!$stmt->execute()) {
            die('Error executing query for sales: ' . $stmt->error);
        }
        $sale_id = $conn->insert_id;  // Get the last inserted sale ID

        // บันทึกข้อมูลการชำระเงิน
        $stmt = $conn->prepare("INSERT INTO payments (Sale_ID, Payment_Date, Payment_Amount, Payment_Method) VALUES (?, ?, ?, ?)");
        if ($stmt === false) {
            die('Error preparing SQL query for payments: ' . $conn->error);
        }
        $stmt->bind_param("isss", $sale_id, $sale_date, $car['Price'], $payment_method);
        if (!$stmt->execute()) {
            die('Error executing query for payments: ' . $stmt->error);
        }

        // อัพเดทสต็อกรถ
        $stmt = $conn->prepare("UPDATE cars SET Stock = Stock - 1 WHERE Car_ID = ? AND Stock > 0");
        if ($stmt === false) {
            die('Error preparing SQL query for stock update: ' . $conn->error);
        }
        $stmt->bind_param("i", $car_id);
        $stmt->execute();

        $conn->commit();

        echo "<script>
                alert('บันทึกข้อมูลการสั่งซื้อเรียบร้อยแล้ว');
                window.location.href = 'cars.php';
              </script>";

    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>
                alert('เกิดข้อผิดพลาด: " . $e->getMessage() . "');
                window.history.back();
              </script>";
    }

    if ($stmt->execute()) {
        echo "Data inserted successfully";  // ทดสอบการบันทึกข้อมูล
    } else {
        echo "Error: " . $stmt->error;  // แสดงข้อผิดพลาดหากบันทึกไม่ได้
    }
    
}
?>




<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายละเอียดรถยนต์ - Honda Thailand</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #e11d3f;
            padding: 10px 0;
            color: white;
            font-size: 18px;
        }
        header .logo img {
            height: 40px;
            margin-left: 20px;
        }
        header nav ul {
            list-style: none;
            display: flex;
            justify-content: flex-end;
            margin-right: 20px;
        }
        header nav ul li {
            margin-left: 20px;
        }
        header nav ul li a {
            color: white;
            text-decoration: none;
        }
        .car-details-container {
            display: flex;
            justify-content: center;
            margin: 3rem auto;
            max-width: 1200px;
            padding: 2rem;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .car-image {
            width: 50%;
            padding-right: 2rem;
        }
        .car-image img {
            width: 100%;
            border-radius: 8px;
        }
        .car-info {
            width: 50%;
        }
        .car-info h1 {
            font-size: 2rem;
            color: #e11d3f;
            margin-bottom: 1rem;
        }
        .car-info .price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #e11d3f;
            margin-bottom: 1.5rem;
        }
        .car-info .description {
            margin-bottom: 1.5rem;
        }
        .car-info ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .car-info ul li {
            margin-bottom: 0.8rem;
        }
        .car-info ul li i {
            color: #e11d3f;
            margin-right: 10px;
        }
        .btn-back {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #6c757d;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 2rem;
        }
        .btn-back:hover {
            background: #5a6268;
        }
        .purchase-form {
            margin-top: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 8px;
            display: none;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .btn-purchase {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #e11d3f;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            margin-right: 1rem;
        }
        .btn-purchase:hover {
            background: #c01836;
        }
        .btn-interest {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #007bff;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 4px;
        }
        .btn-interest:hover {
            background: #0056b3;
        }
        .button-group {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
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
                    <li><a href="index.php">หน้าหลัก</a></li>
                    <li><a href="cars.php">รถยนต์</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="car-details-container">
            <div class="car-image">
                <img src="../<?php echo $car['image_url']; ?>" alt="<?php echo $car['Model']; ?> Image">
            </div>
            <div class="car-info">
                <h1><?php echo $car['Model']; ?> (<?php echo $car['Year']; ?>)</h1>
                <div class="price">
                    ฿ <?php echo number_format($car['Price'], 2); ?>
                </div>
                <div class="description">
                    <h3>คำอธิบาย</h3>
                    <p><?php echo nl2br(htmlspecialchars($car['description'])); ?></p>
                </div>
                <h3>ข้อมูลสเปค</h3>
                <ul>
                    <li><i class="fas fa-cogs"></i> ระบบเกียร์: <?php echo htmlspecialchars($car['transmission']); ?></li>
                    <li><i class="fas fa-tachometer-alt"></i> เครื่องยนต์: <?php echo htmlspecialchars($car['engine']); ?></li>
                    <li><i class="fas fa-gas-pump"></i> ประเภทเชื้อเพลิง: <?php echo htmlspecialchars($car['fuel_type']); ?></li>
                    <li><i class="fas fa-calendar-alt"></i> ปี: <?php echo $car['Year']; ?></li>
                </ul>
                <h3>คุณสมบัติพิเศษ</h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?php echo nl2br(htmlspecialchars($car['features'])); ?></li>
                </ul>

                <button class="btn-purchase" onclick="showPurchaseForm()">สั่งซื้อ</button>

                <div class="purchase-form" id="purchase-form">
                    <h3>กรุณากรอกข้อมูลลูกค้า</h3>
                    <form action="" method="POST">
                        <div class="form-group">
                            <label for="first_name">ชื่อ</label>
                            <input type="text" id="first_name" name="first_name" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">นามสกุล</label>
                            <input type="text" id="last_name" name="last_name" required>
                        </div>
                        <div class="form-group">
                            <label for="phone_number">เบอร์โทร</label>
                            <input type="text" id="phone_number" name="phone_number" required>
                        </div>
                        <div class="form-group">
                            <label for="email">อีเมล</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="address">ที่อยู่</label>
                            <input type="text" id="address" name="address" required>
                        </div>
                        <div class="form-group">
                            <label for="payment_method">วิธีการชำระเงิน</label>
                            <select id="payment_method" name="payment_method" required>
                                <option value="credit_card">บัตรเครดิต</option>
                                <option value="bank_transfer">โอนผ่านธนาคาร</option>
                                <option value="cash_on_delivery">เก็บเงินปลายทาง</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-purchase">ยืนยันการสั่งซื้อ</button>
                    </form>
                </div>

                <a href="cars.php" class="btn-back">กลับไปที่หน้ารถยนต์</a>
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
                    <li><a href="#">นักลงทุนสัมพันธ์</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>บริการ</h4>
                <ul>
                    <li><a href="#">จองทดลองขับ</a></li>
                    <li><a href="#">ซ่อมบำรุง</a></li>
                    <li><a href="#">อะไหล่แท้</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>ติดต่อเรา</h4>
                <p>02-XXX-XXXX</p>
                <p>contact@honda.co.th</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <div class="copyright">
            © 2024 Honda Thailand. สงวนลิขสิทธิ์
        </div>
    </footer>

    <script>
        function showPurchaseForm() {
            document.getElementById('purchase-form').style.display = 'block';
        }
    </script>
</body>
</html>
