<?php
// pages/employees/edit.php
require_once '../../config/db.php';
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// ดึงข้อมูลพนักงาน
$sql = "SELECT * FROM deliveryemployees WHERE EmployeeID = '$id'";
$result = mysqli_query($conn, $sql);
$employee = mysqli_fetch_assoc($result);

if (!$employee) {
    echo "<script>
            alert('ไม่พบข้อมูลพนักงาน');
            window.location.href = 'index.php';
          </script>";
    exit();
}

// อัพเดทข้อมูล
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    $update_sql = "UPDATE deliveryemployees SET 
                   EmployeeName = '$name',
                   EmployeePhone = '$phone'
                   WHERE EmployeeID = '$id'";
                   
    if (mysqli_query($conn, $update_sql)) {
        echo "<script>
                alert('อัพเดทข้อมูลสำเร็จ');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด: " . mysqli_error($conn) . "');</script>";
    }
}

// ดึงข้อมูลการจัดส่งของพนักงาน
$deliveries_sql = "SELECT s.*, p.Description, c.Name as CustomerName
                   FROM shipments s
                   JOIN packages p ON s.PackageID = p.PackageID
                   JOIN customers c ON p.CustomerID = c.CustomerID
                   WHERE s.EmployeeID = '$id'
                   ORDER BY s.ShippingDate DESC
                   LIMIT 5";
$deliveries_result = mysqli_query($conn, $deliveries_sql);
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning">
                    <h4 class="mb-0"><i class="bi bi-pencil-square"></i> แก้ไขข้อมูลพนักงาน</h4>
                </div>
                <div class="card-body">
                    <form action="" method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="name" class="form-label">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo $employee['EmployeeName']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">เบอร์โทรศัพท์ <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?php echo $employee['EmployeePhone']; ?>"
                                   pattern="[0-9]{9,10}" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save"></i> บันทึกการแก้ไข
                            </button>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> ยกเลิก
                            </a>
                        </div>
                    </form>

                    <!-- ประวัติการจัดส่งล่าสุด -->
                    <hr>
                    <h5 class="mt-4">ประวัติการจัดส่งล่าสุด</h5>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>วันที่</th>
                                    <th>พัสดุ</th>
                                    <th>ลูกค้า</th>
                                    <th>สถานะ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($delivery = mysqli_fetch_assoc($deliveries_result)): ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y', strtotime($delivery['ShippingDate'])); ?></td>
                                        <td><?php echo $delivery['Description']; ?></td>
                                        <td><?php echo $delivery['CustomerName']; ?></td>
                                        <td>
                                            <span class="badge <?php 
                                                echo $delivery['Status'] == 'สำเร็จ' ? 'bg-success' : 
                                                    ($delivery['Status'] == 'กำลังจัดส่ง' ? 'bg-warning' : 'bg-danger'); 
                                            ?>">
                                                <?php echo $delivery['Status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>