<?php
session_start();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าหลัก - Honda Thailand</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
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
            
            <!-- เพิ่มปุ่ม สมัครสมาชิก และ เข้าสู่ระบบ -->
            <div class="auth-buttons">
                <?php if (!isset($_SESSION['username'])) { ?>
                    <!-- ถ้าผู้ใช้ยังไม่ได้เข้าสู่ระบบ จะแสดงปุ่ม สมัครสมาชิก และ เข้าสู่ระบบ -->
                    <a href="signup.php" class="btn signup">สมัครสมาชิก</a>
                    <a href="login.php" class="btn login">เข้าสู่ระบบ</a>
                <?php } else { ?>
                    <!-- ถ้าผู้ใช้เข้าสู่ระบบแล้ว จะแสดงปุ่ม ออกจากระบบ -->
                    <a href="logout.php" class="btn logout">ออกจากระบบ</a>
                <?php } ?>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="hero-content">
                <h1>ยินดีต้อนรับสู่ Honda Thailand</h1>
                <h2>ที่สุดของยนตรกรรมแห่งอนาคต</h2>
                <p>สำรวจยนตรกรรมและบริการที่ตอบโจทย์ทุกไลฟ์สไตล์</p>
                <div class="hero-buttons">
                    <a href="cars.php" class="btn primary">ดูรถยนต์ทั้งหมด</a>
                    <a href="contact.php" class="btn secondary">ติดต่อเรา</a>
                </div>
            </div>
        </section>

        <section class="about">
            <h2>เกี่ยวกับเรา</h2>
            <p>Honda Thailand มุ่งมั่นพัฒนานวัตกรรมยานยนต์และบริการ เพื่อสร้างความพึงพอใจสูงสุดแก่ลูกค้า</p>
            <p>เราผสมผสานเทคโนโลยีล้ำสมัยเข้ากับการออกแบบอย่างพิถีพิถัน เพื่อให้คุณได้รับประสบการณ์การขับขี่ที่ดีที่สุด</p>
        </section>

        <section class="featured-cars">
            <h2>รถยนต์ยอดนิยม</h2>
            <div class="car-grid">
                <div class="car-card">
                    <img src="../assets/images/civic.jpg" alt="Honda Civic">
                    <h3>Honda Civic</h3>
                    <p>เริ่มต้น 1,250,000 บาท</p>
                    <a href="car_details.php?Car_ID=1" class="btn">ดูรายละเอียด</a>
                </div>
                <div class="car-card">
                    <img src="../assets/images/crv.jpg" alt="Honda CR-V">
                    <h3>Honda CR-V</h3>
                    <p>เริ่มต้น 1,650,000 บาท</p>
                    <a href="car_details.php?Car_ID=2" class="btn">ดูรายละเอียด</a>
                </div>
                <div class="car-card">
                    <img src="../assets/images/accord.jpg" alt="Honda Accord">
                    <h3>Honda Accord</h3>
                    <p>เริ่มต้น 1,950,000 บาท</p>
                    <a href="car_details.php?Car_ID=3" class="btn">ดูรายละเอียด</a>
                </div>
            </div>
        </section>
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
</body>
</html>
