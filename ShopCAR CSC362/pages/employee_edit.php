<?php
session_start();
include '../config/config.php';

// ตรวจสอบว่าผู้ใช้มีสิทธิ์หรือไม่ (เฉพาะ admin)
if ($_SESSION['role'] !== 'admin') {
    // ถ้าไม่ใช่ admin ให้กลับไปที่หน้าอื่น
    header('Location: employees.php');
    exit();
}

// รับ ID พนักงานที่ต้องการแก้ไข
if (isset($_GET['id'])) {
    $employee_id = $_GET['id'];

    // คำสั่ง SQL สำหรับดึงข้อมูลพนักงานที่ต้องการแก้ไข
    $sql = "SELECT * FROM employees WHERE Employee_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $employee_id); // ผูกตัวแปรกับคำสั่ง SQL
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // ถ้าพบข้อมูลพนักงาน
        $row = $result->fetch_assoc();
    } else {
        echo "ไม่พบข้อมูลพนักงาน.";
        exit();
    }
} else {
    echo "ไม่พบข้อมูลพนักงาน.";
    exit();
}

// หากมีการส่งข้อมูลมาจากฟอร์ม
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // รับข้อมูลจากฟอร์ม
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone = $_POST['phone'];
    $position = $_POST['position'];
    
    // คำสั่ง SQL สำหรับอัปเดตข้อมูลพนักงาน
    $sql = "UPDATE employees SET First_Name = ?, Last_Name = ?, Phone = ?, Position = ? WHERE Employee_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $first_name, $last_name, $phone, $position, $employee_id);

    if ($stmt->execute()) {
        // ถ้าอัปเดตสำเร็จ
        header('Location: employees.php');
        exit();
    } else {
        echo "เกิดข้อผิดพลาดในการอัปเดตข้อมูล: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขข้อมูลพนักงาน - Honda</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Styling for the edit form */
        .form-container {
            max-width: 600px;
            margin: 2rem auto;
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .btn {
            background-color: #e11d3f;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #c41835;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="../assets/images/logo.png" alt="Honda Logo" style="max-width: 150px;">
        </div>
    </header>

    <main>
        <div class="form-container">
            <h2>แก้ไขข้อมูลพนักงาน</h2>
            <form action="employee_edit.php?id=<?php echo $employee_id; ?>" method="POST">
                <div class="form-group">
                    <label for="first_name">ชื่อ:</label>
                    <input type="text" id="first_name" name="first_name" value="<?php echo $row['First_Name']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="last_name">นามสกุล:</label>
                    <input type="text" id="last_name" name="last_name" value="<?php echo $row['Last_Name']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone">เบอร์โทร:</label>
                    <input type="text" id="phone" name="phone" value="<?php echo $row['Phone']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="position">ตำแหน่ง:</label>
                    <select id="position" name="position" required>
                        <option value="พนักงานขาย" <?php if ($row['Position'] == 'พนักงานขาย') echo 'selected'; ?>>พนักงานขาย</option>
                        <option value="พนักงานบริการ" <?php if ($row['Position'] == 'พนักงานบริการ') echo 'selected'; ?>>พนักงานบริการ</option>
                        <option value="ผู้จัดการ" <?php if ($row['Position'] == 'ผู้จัดการ') echo 'selected'; ?>>ผู้จัดการ</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn">อัปเดตข้อมูล</button>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <p>© 2024 Honda Thailand. สงวนลิขสิทธิ์</p>
    </footer>
</body>
</html>
