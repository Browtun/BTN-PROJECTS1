<?php
session_start();
include '../../config/config.php';

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

// ดึงข้อมูลพนักงานทั้งหมดจากฐานข้อมูล
$sql = "SELECT * FROM employees ORDER BY Employee_ID DESC";  // ตรวจสอบชื่อฟิลด์
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการข้อมูลพนักงาน - Honda Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Sarabun', sans-serif;
        }

        .content-container {
            padding: 2rem;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .btn-add {
            background: #28a745;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #f8f9fa;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            text-decoration: none;
            color: white;
        }

        .btn-view { background: #17a2b8; }
        .btn-edit { background: #ffc107; color: black; }
        .btn-delete { background: #dc3545; }
    </style>
</head>
<body>
    <?php include '../includes/sidebar.php'; ?>

    <div class="content-container">
        <div class="page-header">
            <h2>จัดการข้อมูลพนักงาน</h2>
            <a href="employee_add.php" class="btn-add">
                <i class="fas fa-plus"></i>
                เพิ่มข้อมูลพนักงานใหม่
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>รหัสพนักงาน</th>
                    <th>ชื่อ</th>
                    <th>อีเมล</th>
                    <th>เบอร์โทร</th>
                    <th>ตำแหน่ง</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['Employee_ID']; ?></td> <!-- ตรวจสอบชื่อฟิลด์ -->
                    <td><?php echo $row['employee_name'] . ' ' . $row['']; ?></td> <!-- ชื่อเต็ม -->
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['phone']; ?></td> <!-- ตรวจสอบชื่อฟิลด์ -->
                    <td><?php echo $row['Position']; ?></td> <!-- ตรวจสอบชื่อฟิลด์ -->
                    <td class="action-buttons">
                        <a href="employee_view.php?id=<?php echo $row['Employee_ID']; ?>" class="btn btn-view">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="employee_edit.php?id=<?php echo $row['Employee_ID']; ?>" class="btn btn-edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="employee_delete.php?id=<?php echo $row['Employee_ID']; ?>" 
                           class="btn btn-delete" 
                           onclick="return confirm('ยืนยันการลบข้อมูลพนักงานนี้?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
