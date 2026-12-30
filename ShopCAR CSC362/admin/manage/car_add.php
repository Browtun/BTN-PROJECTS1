<?php
session_start();
include '../../config/config.php';

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

// เพิ่มข้อมูลรถยนต์
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $fuel_type = $_POST['fuel_type'];
    $transmission = $_POST['transmission'];
    $engine = $_POST['engine'];
    $image_url = 'assets/images/cars/default.jpg'; // ค่าเริ่มต้นสำหรับภาพ

    // ตรวจสอบว่ามีการอัปโหลดรูปภาพหรือไม่
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../../assets/images/cars/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        $image_url = "assets/images/cars/" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    // บันทึกข้อมูลในฐานข้อมูล
    $sql = "INSERT INTO cars (Model, Year, Price, Stock, fuel_type, transmission, engine, image_url)
        VALUES ('$model', '$year', '$price', '$stock', '$fuel_type', '$transmission', '$engine', '$image_url')";

    if ($conn->query($sql) === TRUE) {
        echo "เพิ่มข้อมูลสำเร็จ";
    } else {
        echo "ข้อผิดพลาด: " . $conn->error;
    }

}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มรถยนต์ - Honda Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .form-container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fff;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .btn-submit {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: #218838;
        }

        .error-message {
            color: red;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>เพิ่มรถยนต์ใหม่</h2>
        <?php if (isset($error_message)): ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>รุ่น</label>
                <input type="text" name="model" required>
            </div>
            <div class="form-group">
                <label>ปี</label>
                <input type="number" name="year" required>
            </div>
            <div class="form-group">
                <label>ราคา</label>
                <input type="number" name="price" required>
            </div>
            <div class="form-group">
                <label>สต็อก</label>
                <input type="number" name="stock" required>
            </div>
            <div class="form-group">
                <label>ประเภทเชื้อเพลิง</label>
                <select name="fuel_type" required>
                    <option value="Petrol">เบนซิน</option>
                    <option value="Hybrid">ไฮบริด</option>
                    <option value="Diesel">ดีเซล</option>
                </select>
            </div>
            <div class="form-group">
                <label>ระบบเกียร์</label>
                <input type="text" name="transmission" required>
            </div>
            <div class="form-group">
                <label>เครื่องยนต์</label>
                <input type="text" name="engine" required>
            </div>
            <div class="form-group">
                <label>อัปโหลดรูปภาพ</label>
                <input type="file" name="image">
            </div>
            <button type="submit" class="btn-submit">บันทึก</button>
        </form>
    </div>
</body>
</html>
