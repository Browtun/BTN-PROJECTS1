<?php
// pages/shipments/edit.php
require_once '../../config/db.php';
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// ดึงข้อมูลการจัดส่ง
$sql = "SELECT * FROM shipments WHERE ShipmentID = '$id'";
$result = mysqli_query($conn, $sql);
$shipment = mysqli_fetch_assoc($result);

if (!$shipment) {
    echo "<script>
            alert('ไม่พบข้อมูลการจัดส่ง');
            window.location.href = 'index.php';
          </script>";
    exit();
}

// ดึงข้อมูลพนักงานจัดส่ง
$employees_sql = "SELECT * FROM deliveryemployees ORDER BY EmployeeName";
$employees_result = mysqli_query($conn, $employees_sql);

// อัพเดทข้อมูล
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $employee_id = mysqli_real_escape_string($conn, $_POST['employee_id']);
    $shipping_date = mysqli_real_escape_string($conn, $_POST['shipping_date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update_sql = "UPDATE shipments SET 
                   EmployeeID = '$employee_id',
                   ShippingDate = '$shipping_date',
                   Status = '$status'
                   WHERE ShipmentID = '$id'";
                   
    if (mysqli_query($conn, $update_sql)) {
        echo "<script>
                alert('อัพเดทข้อมูลสำเร็จ');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด: " . mysqli_error($conn) . "');</script>";
    }
}

// ดึงข้อมูลพัสดุที่กำลังจัดส่ง
$package_sql = "SELECT p.*, c.Name as CustomerName 
                FROM packages p 
                JOIN customers c ON p.CustomerID = c.CustomerID
                WHERE p.PackageID = '{$shipment['PackageID']}'";
$package_result = mysqli_query($conn, $package_sql);
$package = mysqli_fetch_assoc($package_result);
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning">
                    <h4 class="mb-0"><i class="bi bi-pencil-square"></i> แก้ไขข้อมูลการจัดส่ง</h4>
                </div>
                <div class="card-body">
                    <!-- แสดงข้อมูลพัสดุ -->
                    <div class="alert alert-info">
                        <h5>ข้อมูลพัสดุ</h5>
                        <p>รหัสพัสดุ: <?php echo $package['PackageID']; ?></p>
                        <p>รายละเอียด: <?php echo $package['Description']; ?></p>
                        <p>ลูกค้า: <?php echo $package['CustomerName']; ?></p>
                    </div>

                    <form action="" method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="employee_id" class="form-label">พนักงานจัดส่ง</label>
                            <select class="form-select" id="employee_id" name="employee_id" required>
                                <?php 
                                mysqli_data_seek($employees_result, 0);
                                while($employee = mysqli_fetch_assoc($employees_result)): 
                                ?>
                                    <option value="<?php echo $employee['EmployeeID']; ?>"
                                    <?php if($employee['EmployeeID'] == $shipment['EmployeeID']) echo 'selected'; ?>>
                                        <?php echo $employee['EmployeeName']; ?> 
                                        (โทร: <?php echo $employee['EmployeePhone']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="shipping_date" class="form-label">วันที่จัดส่ง</label>
                            <input type="date" class="form-control" id="shipping_date" name="shipping_date"
                                   value="<?php echo $shipment['ShippingDate']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">สถานะ</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="กำลังจัดส่ง" <?php if($shipment['Status'] == 'กำลังจัดส่ง') echo 'selected'; ?>>
                                    กำลังจัดส่ง
                                </option>
                                <option value="สำเร็จ" <?php if($shipment['Status'] == 'สำเร็จ') echo 'selected'; ?>>
                                    สำเร็จ
                                </option>
                                <option value="ไม่สำเร็จ" <?php if($shipment['Status'] == 'ไม่สำเร็จ') echo 'selected'; ?>>
                                    ไม่สำเร็จ
                                </option>
                            </select>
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
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>