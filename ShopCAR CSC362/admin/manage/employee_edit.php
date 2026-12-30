<?php
session_start();
include '../../config/config.php';

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

// รับค่าพารามิเตอร์ id จาก URL
$employee_id = isset($_GET['id']) ? $_GET['id'] : die('ไม่พบข้อมูลพนักงานที่ต้องการ');

// ดึงข้อมูลพนักงานจากฐานข้อมูล
$sql = "SELECT * FROM employees WHERE employee_id = $employee_id";
$result = $conn->query($sql);

// ตรวจสอบว่าพบข้อมูลพนักงานหรือไม่
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    die('ไม่พบข้อมูลพนักงานที่คุณต้องการ');
}

// ตรวจสอบการส่งฟอร์มเพื่ออัปเดตข้อมูล
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับค่าจากฟอร์ม
    $employee_name = $_POST['employee_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $position = $_POST['position'];

    // อัปเดตข้อมูลในฐานข้อมูล
    $update_sql = "UPDATE employees SET employee_name = '$employee_name', email = '$email', phone = '$phone', position = '$position' WHERE employee_id = $employee_id";

    if ($conn->query($update_sql) === TRUE) {
        header("Location: employee_list.php"); // เปลี่ยนเส้นทางกลับไปที่รายการพนักงาน
        exit();
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลพนักงาน - Honda Admin</title>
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

        .form-container {
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .form-container h3 {
            margin-bottom: 1.5rem;
            font-size: 1.75rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 0.75rem;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-top: 0.5rem;
        }

        .btn-save {
            background: #28a745;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            text-decoration: none;
            margin-top: 1rem;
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
            margin-top: 1rem;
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
            <h2>แก้ไขข้อมูลพนักงาน</h2>
            <a href="employee_list.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> กลับไปที่รายการพนักงาน
            </a>
        </div>

        <div class="form-container">
            <h3>แก้ไขข้อมูลพนักงาน</h3>
            <form action="employee_edit.php?id=<?php echo $row['employee_id']; ?>" method="POST">
                <div class="form-group">
                    <label for="name">ชื่อ</label>
                    <input type="text" id="name" name="name" value="<?php echo $row['name']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">อีเมล</label>
                    <input type="email" id="email" name="email" value="<?php echo $row['email']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone">เบอร์โทร</label>
                    <input type="text" id="phone" name="phone" value="<?php echo $row['phone']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="position">ตำแหน่ง</label>
                    <input type="text" id="position" name="position" value="<?php echo $row['position']; ?>" required>
                </div>

                <button type="submit" class="btn-save">บันทึกการแก้ไข</button>
            </form>
        </div>
    </div>
</body>
</html>
