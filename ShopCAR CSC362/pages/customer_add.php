<?php
include '../config/config.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับข้อมูลจากแบบฟอร์ม
    $employee_name = $_POST['employee_name'];
    $position = $_POST['position'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $salary = $_POST['salary'];

    // ตรวจสอบข้อมูลที่กรอกเข้ามา
    if (empty($employee_name) || empty($position) || empty($phone) || empty($email) || empty($salary)) {
        $error_message = "กรุณากรอกข้อมูลให้ครบถ้วน";
    } else {
        // SQL สำหรับเพิ่มข้อมูลพนักงาน
        $sql = "INSERT INTO employees (employee_name, position, phone, email, salary) 
                VALUES ('$employee_name', '$position', '$phone', '$email', '$salary')";
        
        if ($conn->query($sql) === TRUE) {
            // ถ้าเพิ่มข้อมูลสำเร็จ
            header("Location: employees.php");
            exit();
        } else {
            // ถ้าเพิ่มข้อมูลไม่สำเร็จ
            $error_message = "เกิดข้อผิดพลาด: " . $conn->error;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มลูกค้าใหม่ - Honda</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .form-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        .form-control:focus {
            outline: none;
            border-color: #e11d3f;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .btn-submit {
            background: #e11d3f;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            border-radius: 4px;
            margin-left: 1rem;
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
            <h2>เพิ่มลูกค้าใหม่</h2>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>ชื่อ</label>
                        <input type="text" name="first_name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>นามสกุล</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>เบอร์โทรศัพท์</label>
                        <input type="tel" name="phone" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>อีเมล</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>ที่อยู่</label>
                    <textarea name="address" class="form-control" rows="3" required></textarea>
                </div>

                <div>
                    <button type="submit" class="btn-submit">บันทึก</button>
                    <a href="customers.php" class="btn-cancel">ยกเลิก</a>
                </div>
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

    <script>
        // ตรวจสอบเบอร์โทรให้เป็นตัวเลขเท่านั้น
        document.querySelector('input[name="phone"]').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>
</html>