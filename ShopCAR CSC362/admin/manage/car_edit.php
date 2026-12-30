<?php
session_start();
include '../../config/config.php';

// ตรวจสอบการล็อกอิน
if(!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

// รับค่าพารามิเตอร์ id จาก URL
$id = isset($_GET['id']) ? $_GET['id'] : die('ไม่พบข้อมูลที่ต้องการ');

// ดึงข้อมูลรถจากฐานข้อมูล
$sql = "SELECT * FROM cars WHERE Car_ID = $id";
$result = $conn->query($sql);

// ตรวจสอบว่าได้ข้อมูลรถยนต์หรือไม่
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    die('ไม่พบข้อมูลรถยนต์ที่คุณต้องการ');
}

// ตรวจสอบการส่งข้อมูลผ่านฟอร์ม
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับค่าจากฟอร์ม
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $fuel_type = $_POST['fuel_type'];
    $transmission = $_POST['transmission'];
    $engine = $_POST['engine'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];

    // การอัพโหลดไฟล์ภาพ
    $image_url = $row['image_url']; // ใช้ภาพเดิมหากไม่อัพโหลดใหม่
    if ($_FILES['image']['error'] == 0) {
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_name = 'assets/images/cars/' . uniqid() . '_' . $_FILES['image']['name'];
        move_uploaded_file($image_tmp, '../../' . $image_name);
        $image_url = $image_name;
    }

    // อัปเดตข้อมูลในฐานข้อมูล
    $update_sql = "UPDATE cars SET Model = ?, Year = ?, Price = ?, fuel_type = ?, transmission = ?, engine = ?, Stock = ?, Description = ?, image_url = ? WHERE Car_ID = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("siissssssi", $model, $year, $price, $fuel_type, $transmission, $engine, $stock, $description, $image_url, $id);
    
    if ($stmt->execute()) {
        header("Location: cars.php"); // ถ้าสำเร็จจะไปที่หน้าแสดงรายการรถยนต์
        exit();
    } else {
        echo "เกิดข้อผิดพลาด: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลรถยนต์ - Honda Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }

        .content-container {
            padding: 2rem;
        }

        .page-header {
            margin-bottom: 2rem;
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

        .btn-save {
            padding: 0.5rem 1rem;
            background: #28a745;
            color: white;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-save:hover {
            background: #218838;
        }

        .btn-back {
            padding: 0.5rem 1rem;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-back:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <?php include '../includes/sidebar.php'; ?>

    <div class="content-container">
        <div class="page-header">
            <h2>แก้ไขข้อมูลรถยนต์</h2>
            <a href="cars.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> กลับไปที่รายการรถยนต์
            </a>
        </div>

        <form action="car_edit.php?id=<?php echo $row['Car_ID']; ?>" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="model">รุ่น</label>
                <input type="text" id="model" name="model" class="form-control" value="<?php echo $row['Model']; ?>" required>
            </div>

            <div class="form-group">
                <label for="year">ปี</label>
                <input type="number" id="year" name="year" class="form-control" value="<?php echo $row['Year']; ?>" required>
            </div>

            <div class="form-group">
                <label for="price">ราคา</label>
                <input type="number" id="price" name="price" class="form-control" value="<?php echo $row['Price']; ?>" required>
            </div>

            <div class="form-group">
                <label for="fuel_type">ประเภทเชื้อเพลิง</label>
                <select id="fuel_type" name="fuel_type" class="form-control" required>
                    <option value="Petrol" <?php if ($row['fuel_type'] == 'Petrol') echo 'selected'; ?>>เบนซิน</option>
                    <option value="Hybrid" <?php if ($row['fuel_type'] == 'Hybrid') echo 'selected'; ?>>ไฮบริด</option>
                    <option value="Diesel" <?php if ($row['fuel_type'] == 'Diesel') echo 'selected'; ?>>ดีเซล</option>
                </select>
            </div>

            <div class="form-group">
                <label for="transmission">การขับเคลื่อน</label>
                <input type="text" id="transmission" name="transmission" class="form-control" value="<?php echo $row['transmission']; ?>" required>
            </div>

            <div class="form-group">
                <label for="engine">เครื่องยนต์</label>
                <input type="text" id="engine" name="engine" class="form-control" value="<?php echo $row['engine']; ?>" required>
            </div>

            <div class="form-group">
                <label for="stock">สต็อก</label>
                <input type="number" id="stock" name="stock" class="form-control" value="<?php echo $row['Stock']; ?>" required>
            </div>

            <div class="form-group">
                <label for="description">รายละเอียด</label>
                <textarea id="description" name="description" class="form-control" rows="4" required><?php echo $row['Description']; ?></textarea>
            </div>

            <div class="form-group">
                <label for="image">อัพโหลดรูปภาพ</label>
                <input type="file" id="image" name="image" class="form-control">
                <small>หากไม่ต้องการเปลี่ยนรูปภาพสามารถปล่อยว่างไว้</small>
            </div>

            <button type="submit" class="btn-save">บันทึกการเปลี่ยนแปลง</button>
        </form>
    </div>
</body>
</html>
