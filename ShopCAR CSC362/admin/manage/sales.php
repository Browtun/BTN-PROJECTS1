<?php
session_start();
include '../../config/config.php';

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

// ดึงข้อมูลการขายทั้งหมดจากฐานข้อมูล
$sql = "SELECT * FROM sales ORDER BY sale_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการข้อมูลการขาย - Honda Admin</title>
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
            <h2>จัดการข้อมูลการขาย</h2>
            <a href="sale_add.php" class="btn-add">
                <i class="fas fa-plus"></i>
                เพิ่มการขายใหม่
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>รหัสการขาย</th>
                    <th>ชื่อผู้ซื้อ</th>
                    <th>รถที่ซื้อ</th>
                    <th>จำนวนเงิน</th>
                    <th>วันที่ขาย</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['sale_id']; ?></td>
                    <td><?php echo $row['customer_name']; ?></td>
                    <td><?php echo $row['car_model']; ?></td>
                    <td><?php echo number_format($row['amount'], 2); ?> บาท</td>
                    <td><?php echo date('d/m/Y', strtotime($row['sale_date'])); ?></td>
                    <td class="action-buttons">
                        <a href="sale_view.php?id=<?php echo $row['sale_id']; ?>" class="btn btn-view">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="sale_edit.php?id=<?php echo $row['sale_id']; ?>" class="btn btn-edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="sale_delete.php?id=<?php echo $row['sale_id']; ?>" 
                           class="btn btn-delete" 
                           onclick="return confirm('ยืนยันการลบข้อมูลการขายนี้?')">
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
