<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../config.php';

// สำหรับเพิ่มข้อมูลรถ
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];
    
    // จัดการอัพโหลดรูปภาพ
    if(isset($_FILES['image'])) {
        $target_dir = "../assets/images/cars/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image_path = "assets/images/cars/" . basename($_FILES["image"]["name"]);
    }
    
    $sql = "INSERT INTO cars (Model, Year, Price, Stock, description, image_url) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siidss", $model, $year, $price, $stock, $description, $image_path);
    
    if ($stmt->execute()) {
        $success = "เพิ่มข้อมูลรถสำเร็จ";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ดึงข้อมูลรถทั้งหมด
$sql = "SELECT * FROM cars";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการข้อมูลรถ - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-container {
            padding: 20px;
        }
        .car-table {
            width: 100%;
            border-collapse: collapse;
        }
        .car-table th, .car-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .car-table th {
            background: #f4f4f4;
        }
        .btn-add {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }
        .btn-edit { background: #ffc107; }
        .btn-delete { background: #dc3545; color: white; }
        .car-image {
            max-width: 100px;
            height: auto;
        }
        .form-container {
            max-width: 600px;
            margin: 20px 0;
            padding: 20px;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <h1>จัดการข้อมูลรถ</h1>
        
        <!-- ฟอร์มเพิ่มรถ -->
        <div class="form-container">
            <h3>เพิ่มรถใหม่</h3>
            <form method="POST" enctype="multipart/form-data">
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
                    <input type="number" name="price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>สต็อก</label>
                    <input type="number" name="stock" required>
                </div>
                <div class="form-group">
                    <label>รายละเอียด</label>
                    <textarea name="description" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label>รูปภาพ</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                <button type="submit" class="btn-add">บันทึก</button>
            </form>
        </div>

        <!-- ตารางแสดงรถทั้งหมด -->
        <table class="car-table">
            <thead>
                <tr>
                    <th>รูปภาพ</th>
                    <th>รุ่น</th>
                    <th>ปี</th>
                    <th>ราคา</th>
                    <th>สต็อก</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><img src="../<?php echo $row['image_url']; ?>" class="car-image"></td>
                    <td><?php echo $row['Model']; ?></td>
                    <td><?php echo $row['Year']; ?></td>
                    <td><?php echo number_format($row['Price'], 2); ?> บาท</td>
                    <td><?php echo $row['Stock']; ?></td>
                    <td>
                        <a href="edit_car.php?id=<?php echo $row['Car_ID']; ?>" class="btn-edit">แก้ไข</a>
                        <a href="delete_car.php?id=<?php echo $row['Car_ID']; ?>" 
                           class="btn-delete" 
                           onclick="return confirm('ยืนยันการลบ?')">ลบ</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>