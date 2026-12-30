<?php
session_start();
include '../config/config.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);


// ตรวจสอบสิทธิ์ว่าเป็น Admin หรือไม่
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $model = $_POST['model'];
    $year = $_POST['year'];
    $fuel_type = $_POST['fuel_type'];
    $transmission = $_POST['transmission'];
    $engine = $_POST['engine'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];
    $specifications = $_POST['specifications'];
    $features = $_POST['features'];

    // ตรวจสอบและอัปโหลดรูปภาพ
    $image_url = 'assets/images/cars/default.jpg'; // ค่าเริ่มต้นหากไม่มีรูปภาพ
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../assets/images/cars/";
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_url = "assets/images/cars/" . $image_name;
        }
    }

    // บันทึกข้อมูลรถยนต์
    $stmt = $conn->prepare("INSERT INTO cars (Model, Year, fuel_type, transmission, engine, Price, Stock, image_url, description, specifications, features) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssdisssss", $model, $year, $fuel_type, $transmission, $engine, $price, $stock, $image_url, $description, $specifications, $features);




    if ($stmt->execute()) {
        header("Location: cars.php");
        exit;
    } else {
        $error_message = "ไม่สามารถเพิ่มข้อมูลรถยนต์ได้: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มรถยนต์ใหม่ - Honda Thailand</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .form-container {
            max-width: 800px;
            margin: 3rem auto;
            background: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
            color: #e11d3f;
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
        }

        .form-control:focus {
            border-color: #e11d3f;
            outline: none;
            box-shadow: 0 0 5px rgba(225, 29, 63, 0.2);
        }

        .btn {
            padding: 0.75rem 1.5rem;
            background: #e11d3f;
            color: #fff;
            text-align: center;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #c41835;
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .error-message {
            color: #dc3545;
            margin-bottom: 1rem;
            font-size: 0.9rem;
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
                    <li><a href="cars.php" class="active">รถยนต์</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="form-container">
            <h1 class="form-title">เพิ่มรถยนต์ใหม่</h1>

            <?php if (isset($error_message)) { ?>
                <p class="error-message"><?php echo $error_message; ?></p>
            <?php } ?>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>รุ่น</label>
                    <input type="text" name="model" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>ปี</label>
                    <input type="number" name="year" class="form-control" min="2000" max="2024" required>
                </div>
                <div class="form-group">
                    <label>ประเภทเชื้อเพลิง</label>
                    <select name="fuel_type" class="form-control" required>
                        <option value="Petrol">เบนซิน</option>
                        <option value="Hybrid">ไฮบริด</option>
                        <option value="Diesel">ดีเซล</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>ระบบเกียร์</label>
                    <input type="text" name="transmission" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>เครื่องยนต์</label>
                    <input type="text" name="engine" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>ราคา</label>
                    <input type="number" name="price" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>จำนวนในสต็อก</label>
                    <input type="number" name="stock" class="form-control" required>
                </div>

                <!-- ฟิลด์ใหม่สำหรับคำอธิบาย, สเปค, และคุณสมบัติพิเศษ -->
                <div class="form-group">
                    <label>คำอธิบาย</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label>ข้อมูลสเปค</label>
                    <textarea name="specifications" class="form-control" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label>คุณสมบัติพิเศษ</label>
                    <textarea name="features" class="form-control" rows="4" required></textarea>
                </div>

                <div class="form-group">
                    <label>รูปภาพ</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn">บันทึก</button>
                    <a href="cars.php" class="btn btn-secondary">ยกเลิก</a>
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
        </div>
        <div class="copyright">
            © 2024 Honda Thailand. สงวนลิขสิทธิ์
        </div>
    </footer>
</body>
</html>
