<?php
session_start(); // เริ่มต้น session

// ตรวจสอบว่าผู้ใช้ล็อกอินหรือยัง
$is_logged_in = isset($_SESSION['user_id']);
?>

<header>
    <div class="top-bar">
        <div class="logo">
            <img src="../assets/images/logo.png" alt="Honda Logo">
        </div>
        <nav>
            <ul>
                <li><a href="index.php" class="active">หน้าหลัก</a></li>
                <li><a href="cars.php">รถยนต์</a></li>
                <li><a href="customers.php">ลูกค้า</a></li>
                <li><a href="employees.php">พนักงาน</a></li>
                <li><a href="payments.php">การชำระเงิน</a></li>
                <li><a href="sales.php">การขาย</a></li>
                <li><a href="services.php">บริการ</a></li>
            </ul>
        </nav>

        <div class="auth-buttons">
            <?php if (!$is_logged_in): ?>
                <!-- หากยังไม่ล็อกอิน ให้แสดงปุ่ม login และ signup -->
                <a href="login.php" class="btn login">เข้าสู่ระบบ</a>
                <a href="signup.php" class="btn signup">สมัครสมาชิก</a>
            <?php else: ?>
                <!-- หากล็อกอินแล้ว ให้แสดงปุ่ม Logout และชื่อผู้ใช้ -->
                <a href="logout.php" class="btn logout">ออกจากระบบ</a>
                <span>สวัสดี, <?php echo $_SESSION['username']; ?></span>
            <?php endif; ?>
        </div>
    </div>
</header>
