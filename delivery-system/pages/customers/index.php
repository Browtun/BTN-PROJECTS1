<?php
// pages/customers/index.php
require_once '../../config/db.php';
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// Query for customers list
$sql = "SELECT * FROM customers ORDER BY CustomerID DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-people"></i> จัดการข้อมูลลูกค้า</h2>
        <a href="add.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> เพิ่มลูกค้าใหม่
        </a>
    </div>

    <!-- Search Box -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchInput" class="form-control" placeholder="ค้นหาลูกค้า...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Customers Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>รหัสลูกค้า</th>
                            <th>ชื่อ-นามสกุล</th>
                            <th>ที่อยู่</th>
                            <th>เบอร์โทร</th>
                            <th>อีเมล</th>
                            <th>การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $row['CustomerID']; ?></td>
                                <td><?php echo $row['Name']; ?></td>
                                <td><?php echo $row['Address']; ?></td>
                                <td><?php echo $row['PhoneNumber']; ?></td>
                                <td><?php echo $row['Email']; ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $row['CustomerID']; ?>" 
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> แก้ไข
                                    </a>
                                    <a href="delete.php?id=<?php echo $row['CustomerID']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('คุณต้องการลบข้อมูลลูกค้านี้ใช่หรือไม่?');">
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