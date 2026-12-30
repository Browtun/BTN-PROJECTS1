<?php
// pages/packages/index.php
require_once '../../config/db.php';
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// Query packages with customer information
$sql = "SELECT p.*, c.Name as CustomerName 
        FROM packages p 
        LEFT JOIN customers c ON p.CustomerID = c.CustomerID 
        ORDER BY p.PackageID DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-box"></i> จัดการข้อมูลพัสดุ</h2>
        <a href="add.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> เพิ่มพัสดุใหม่
        </a>
    </div>

    <!-- Search Box -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchInput" class="form-control" placeholder="ค้นหาพัสดุ...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Packages Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>รหัสพัสดุ</th>
                            <th>รายละเอียด</th>
                            <th>น้ำหนัก (kg)</th>
                            <th>ขนาด</th>
                            <th>ค่าจัดส่ง</th>
                            <th>ลูกค้า</th>
                            <th>การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $row['PackageID']; ?></td>
                                <td><?php echo $row['Description']; ?></td>
                                <td><?php echo number_format($row['Weight'], 2); ?></td>
                                <td><?php echo $row['Dimensions']; ?></td>
                                <td><?php echo number_format($row['ShippingCost'], 2); ?></td>
                                <td><?php echo $row['CustomerName']; ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $row['PackageID']; ?>" 
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> แก้ไข
                                    </a>
                                    <a href="delete.php?id=<?php echo $row['PackageID']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('คุณต้องการลบข้อมูลพัสดุนี้ใช่หรือไม่?');">
                                        <i class="bi bi-trash"></i> ลบ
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