<?php
// pages/shipments/add.php
require_once '../../config/db.php';
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// ดึงข้อมูลพัสดุที่ยังไม่ได้จัดส่ง
$packages_sql = "SELECT p.*, c.Name as CustomerName 
                 FROM packages p 
                 LEFT JOIN customers c ON p.CustomerID = c.CustomerID
                 WHERE p.PackageID NOT IN (SELECT PackageID FROM shipments)
                 ORDER BY p.PackageID DESC";
$packages_result = mysqli_query($conn, $packages_sql);

// ดึงข้อมูลพนักงานจัดส่ง
$employees_sql = "SELECT * FROM deliveryemployees ORDER BY EmployeeName";
$employees_result = mysqli_query($conn, $employees_sql);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $package_id = mysqli_real_escape_string($conn, $_POST['package_id']);
    $employee_id = mysqli_real_escape_string($conn, $_POST['employee_id']);
    $shipping_date = mysqli_real_escape_string($conn, $_POST['shipping_date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $sql = "INSERT INTO shipments (PackageID, EmployeeID, ShippingDate, Status) 
            VALUES ('$package_id', '$employee_id', '$shipping_date', '$status')";
            
    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('เพิ่มข้อมูลการจัดส่งสำเร็จ');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-truck"></i> เพิ่มการจัดส่งใหม่</h4>
                </div>
                <div class="card-body">
                    <form action="" method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="package_id" class="form-label">เลือกพัสดุ <span class="text-danger">*</span></label>
                            <select class="form-select" id="package_id" name="package_id" required>
                                <option value="">เลือกพัสดุ</option>
                                <?php while($package = mysqli_fetch_assoc($packages_result)): ?>
                                    <option value="<?php echo $package['PackageID']; ?>">
                                        รหัส: <?php echo $package['PackageID']; ?> - 
                                        <?php echo $package['Description']; ?> 
                                        (ลูกค้า: <?php echo $package['CustomerName']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="employee_id" class="form-label">พนักงานจัดส่ง <span class="text-danger">*</span></label>
                            <select class="form-select" id="employee_id" name="employee_id" required>
                                <option value="">เลือกพนักงาน</option>
                                <?php while($employee = mysqli_fetch_assoc($employees_result)): ?>
                                    <option value="<?php echo $employee['EmployeeID']; ?>">
                                        <?php echo $employee['EmployeeName']; ?> 
                                        (โทร: <?php echo $employee['EmployeePhone']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="shipping_date" class="form-label">วันที่จัดส่ง <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="shipping_date" name="shipping_date"
                                   value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">สถานะ <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="กำลังจัดส่ง">กำลังจัดส่ง</option>
                                <option value="สำเร็จ">สำเร็จ</option>
                                <option value="ไม่สำเร็จ">ไม่สำเร็จ</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> บันทึกข้อมูล
                            </button>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> ยกเลิก
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>