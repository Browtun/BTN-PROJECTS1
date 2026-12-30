<?php
include '../config/config.php';

// ตรวจสอบว่าได้รับ Customer_ID หรือไม่
if (isset($_GET['id'])) {
    $customer_id = $_GET['id'];

    // ดึงข้อมูลลูกค้าจากฐานข้อมูล
    $sql = "SELECT * FROM customers WHERE Customer_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $customer = $result->fetch_assoc();
    } else {
        echo "ไม่พบข้อมูลลูกค้าที่ต้องการแก้ไข";
        exit;
    }
}

// อัปเดตข้อมูลลูกค้าเมื่อฟอร์มถูกส่ง
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone_number = $_POST['phone_number'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    // คำสั่ง SQL สำหรับอัปเดตข้อมูล
    $update_sql = "UPDATE customers SET First_Name = ?, Last_Name = ?, Phone_Number = ?, Email = ?, Address = ? WHERE Customer_ID = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param('sssssi', $first_name, $last_name, $phone_number, $email, $address, $customer_id);

    if ($update_stmt->execute()) {
        header('Location: customers.php'); // เปลี่ยนเส้นทางกลับไปยังหน้าแสดงข้อมูลลูกค้า
    } else {
        echo "เกิดข้อผิดพลาดในการอัปเดตข้อมูล";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขข้อมูลลูกค้า</title>
    <link rel="stylesheet" href="../assets/css/style.css">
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
        <div class="form-container">
            <h2>แก้ไขข้อมูลลูกค้า</h2>
            <form method="POST">
                <label for="first_name">ชื่อ:</label>
                <input type="text" name="first_name" id="first_name" value="<?php echo $customer['First_Name']; ?>" required>

                <label for="last_name">นามสกุล:</label>
                <input type="text" name="last_name" id="last_name" value="<?php echo $customer['Last_Name']; ?>" required>

                <label for="phone_number">เบอร์โทรศัพท์:</label>
                <input type="text" name="phone_number" id="phone_number" value="<?php echo $customer['Phone_Number']; ?>" required>

                <label for="email">อีเมล:</label>
                <input type="email" name="email" id="email" value="<?php echo $customer['Email']; ?>" required>

                <label for="address">ที่อยู่:</label>
                <textarea name="address" id="address" required><?php echo $customer['Address']; ?></textarea>

                <button type="submit">อัปเดตข้อมูล</button>
            </form>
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
