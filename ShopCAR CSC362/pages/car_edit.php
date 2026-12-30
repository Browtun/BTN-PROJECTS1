<?php
session_start();
include '../config/config.php';

// ตรวจสอบสิทธิ์ว่าเป็น Admin หรือไม่
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// ตรวจสอบว่ามี ID ถูกส่งมา
if (!isset($_GET['id'])) {
    header("Location: cars.php");
    exit;
}

$car_id = $_GET['id'];

// ดึงข้อมูลรถยนต์เพื่อนำไปแก้ไข
$stmt = $conn->prepare("SELECT * FROM cars WHERE Car_ID = ?");
$stmt->bind_param("i", $car_id);
$stmt->execute();
$result = $stmt->get_result();
$car = $result->fetch_assoc();

if (!$car) {
    header("Location: cars.php");
    exit;
}

// เมื่อมีการส่งฟอร์ม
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

    // ตรวจสอบและอัปโหลดรูปภาพใหม่ (ถ้ามี)
    $image_url = $car['image_url']; // ใช้รูปภาพเดิมถ้าไม่มีการอัปโหลดใหม่
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../assets/images/cars/";
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_url = "assets/images/cars/" . $image_name;
        }
    }

    // อัปเดตข้อมูลรถยนต์
    $stmt = $conn->prepare("UPDATE cars SET Model = ?, Year = ?, fuel_type = ?, transmission = ?, engine = ?, Price = ?, Stock = ?, image_url = ?, description = ?, specifications = ?, features = ? WHERE Car_ID = ?");
    $stmt->bind_param("sssssdsssssi", $model, $year, $fuel_type, $transmission, $engine, $price, $stock, $image_url, $description, $specifications, $features, $car_id);

    if ($stmt->execute()) {
        header("Location: cars.php");
        exit;
    } else {
        $error_message = "ไม่สามารถแก้ไขข้อมูลรถยนต์ได้: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขข้อมูลรถยนต์ - Honda Thailand</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* เรียกใช้ CSS ที่เหมือนกับโค้ดเดิม */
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

        footer {
            background-color: #e11d3f;
            padding: 1rem;
            color: white;
            text-align: center;
        }

        footer .footer-content {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        footer .footer-content .footer-section {
            margin: 0 20px;
        }

        footer .footer-content ul {
            list-style: none;
            padding: 0;
        }

        footer .footer-content ul li {
            margin-bottom: 8px;
        }

        footer .footer-content ul li a {
            color: white;
            text-decoration: none;
        }

        .footer-section h4 {
            margin-bottom: 10px;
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
            <h1 class="form-title">แก้ไขข้อมูลรถยนต์</h1>

            <?php if (isset($error_message)) { ?>
                <p class="error-message"><?php echo $error_message; ?></p>
            <?php } ?>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>รุ่น</label>
                    <input type="text" name="model" class="form-control" value="<?php echo htmlspecialchars($car['Model']); ?>" required>
                </div>
                <div class="form-group">
                    <label>ปี</label>
                    <input type="number" name="year" class="form-control" min="2000" max="2024" value="<?php echo $car['Year']; ?>" required>
                </div>
                <div class="form-group">
                    <label>ประเภทเชื้อเพลิง</label>
                    <select name="fuel_type" class="form-control" required>
                        <option value="Petrol" <?php echo $car['fuel_type'] == 'Petrol' ? 'selected' : ''; ?>>เบนซิน</option>
                        <option value="Hybrid" <?php echo $car['fuel_type'] == 'Hybrid' ? 'selected' : ''; ?>>ไฮบริด</option>
                        <option value="Diesel" <?php echo $car['fuel_type'] == 'Diesel' ? 'selected' : ''; ?>>ดีเซล</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>ระบบเกียร์</label>
                    <input type="text" name="transmission" class="form-control" value="<?php echo htmlspecialchars($car['transmission']); ?>" required>
                </div>
                <div class="form-group">
                    <label>เครื่องยนต์</label>
                    <input type="text" name="engine" class="form-control" value="<?php echo htmlspecialchars($car['engine']); ?>" required>
                </div>
                <div class="form-group">
                    <label>ราคา</label>
                    <input type="number" name="price" class="form-control" value="<?php echo $car['Price']; ?>" required>
                </div>
                <div class="form-group">
                    <label>จำนวนในสต็อก</label>
                    <input type="number" name="stock" class="form-control" value="<?php echo $car['Stock']; ?>" required>
                </div>
                <div class="form-group">
                    <label>คำอธิบาย</label>
                    <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($car['description']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>สเปค</label>
                    <textarea name="specifications" class="form-control" rows="4" required><?php echo htmlspecialchars($car['specifications']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>คุณสมบัติ</label>
                    <textarea name="features" class="form-control" rows="4" required><?php echo htmlspecialchars($car['features']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>รูปภาพ</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <p>ปัจจุบัน: <img src="../<?php echo $car['image_url']; ?>" alt="Car Image" style="height: 100px; margin-top: 10px;"></p>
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
