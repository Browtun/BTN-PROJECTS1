<?php
// pages/employees/index.php
require_once '../../config/db.php';
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// Query employees and count their deliveries
$sql = "SELECT e.*, COUNT(s.ShipmentID) as TotalDeliveries,
        SUM(CASE WHEN s.Status = 'สำเร็จ' THEN 1 ELSE 0 END) as SuccessDeliveries
        FROM deliveryemployees e
        LEFT JOIN shipments s ON e.EmployeeID = s.EmployeeID
        GROUP BY e.EmployeeID
        ORDER BY e.EmployeeID DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-person-badge"></i> จัดการข้อมูลพนักงานจัดส่ง</h2>
        <a href="add.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> เพิ่มพนักงานใหม่
        </a>
    </div>

    <!-- Search Box -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchInput" class="form-control" placeholder="ค้นหาพนักงาน...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Employees Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>รหัสพนักงาน</th>
                            <th>ชื่อ-นามสกุล</th>
                            <th>เบอร์โทร</th>
                            <th>งานจัดส่งทั้งหมด</th>
                            <th>จัดส่งสำเร็จ</th>
                            <th>อัตราความสำเร็จ</th>
                            <th>การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): 
                            $successRate = $row['TotalDeliveries'] > 0 ? 
                                ($row['SuccessDeliveries'] / $row['TotalDeliveries']) * 100 : 0;
                        ?>
                            <tr>
                                <td><?php echo $row['EmployeeID']; ?></td>
                                <td><?php echo $row['EmployeeName']; ?></td>
                                <td><?php echo $row['EmployeePhone']; ?></td>
                                <td><?php echo $row['TotalDeliveries']; ?></td>
                                <td><?php echo $row['SuccessDeliveries']; ?></td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: <?php echo $successRate; ?>%">
                                            <?php echo number_format($successRate, 1); ?>%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?php echo $row['EmployeeID']; ?>" 
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> แก้ไข
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>