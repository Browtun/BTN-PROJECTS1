<?php
// pages/shipments/index.php
require_once '../../config/db.php';
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// Query shipments with related information
$sql = "SELECT s.*, 
        p.Description as PackageDescription, 
        p.Weight,
        c.Name as CustomerName,
        e.EmployeeName 
        FROM shipments s
        JOIN packages p ON s.PackageID = p.PackageID
        JOIN customers c ON p.CustomerID = c.CustomerID
        JOIN deliveryemployees e ON s.EmployeeID = e.EmployeeID
        ORDER BY s.ShippingDate DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-truck"></i> จัดการการจัดส่ง</h2>
        <a href="add.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> เพิ่มการจัดส่งใหม่
        </a>
    </div>

    <!-- Search Box -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchInput" class="form-control" placeholder="ค้นหาการจัดส่ง...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Shipments Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>รหัสจัดส่ง</th>
                            <th>วันที่จัดส่ง</th>
                            <th>พัสดุ</th>
                            <th>น้ำหนัก</th>
                            <th>ลูกค้า</th>
                            <th>พนักงานจัดส่ง</th>
                            <th>สถานะ</th>
                            <th>การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $row['ShipmentID']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['ShippingDate'])); ?></td>
                                <td><?php echo $row['PackageDescription']; ?></td>
                                <td><?php echo number_format($row['Weight'], 2); ?> kg</td>
                                <td><?php echo $row['CustomerName']; ?></td>
                                <td><?php echo $row['EmployeeName']; ?></td>
                                <td>
                                    <span class="badge <?php 
                                        echo $row['Status'] == 'สำเร็จ' ? 'bg-success' : 
                                            ($row['Status'] == 'กำลังจัดส่ง' ? 'bg-warning' : 'bg-danger'); 
                                    ?>">
                                        <?php echo $row['Status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?php echo $row['ShipmentID']; ?>" 
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> แก้ไข
                                    </a>
                                    <a href="tracking.php?id=<?php echo $row['ShipmentID']; ?>" 
                                       class="btn btn-info btn-sm">
                                        <i class="bi bi-geo-alt"></i> ติดตาม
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