<?php
// pages/packages/edit.php
require_once '../../config/db.php';
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// ดึงข้อมูลพัสดุ
$sql = "SELECT * FROM packages WHERE PackageID = '$id'";
$result = mysqli_query($conn, $sql);
$package = mysqli_fetch_assoc($result);

if (!$package) {
    echo "<script>
            alert('ไม่พบข้อมูลพัสดุ');
            window.location.href = 'index.php';
          </script>";
    exit();
}

// ดึงข้อมูลลูกค้าทั้งหมด
$customers_sql = "SELECT * FROM customers ORDER BY Name";
$customers_result = mysqli_query($conn, $customers_sql);

// อัพเดทข้อมูล
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $weight = mysqli_real_escape_string($conn, $_POST['weight']);
    $dimensions = mysqli_real_escape_string($conn, $_POST['dimensions']);
    $shipping_cost = mysqli_real_escape_string($conn, $_POST['shipping_cost']);
    $customer_id = mysqli_real_escape_string($conn, $_POST['customer_id']);
    
    $update_sql = "UPDATE packages SET 
                   Description = '$description',
                   Weight = '$weight',
                   Dimensions = '$dimensions',
                   ShippingCost = '$shipping_cost',
                   CustomerID = '$customer_id'
                   WHERE PackageID = '$id'";
                   
    if (mysqli_query($conn, $update_sql)) {
        echo "<script>
                alert('อัพเดทข้อมูลสำเร็จ');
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
                <div class="card-header bg-warning">
                    <h4 class="mb-0"><i class="bi bi-pencil-square"></i> แก้ไขข้อมูลพัสดุ</h4>
                </div>
                <div class="card-body">
                    <form action="" method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="customer_id" class="form-label">ลูกค้า <span class="text-danger">*</span></label>
                            <select class="form-select" id="customer_id" name="customer_id" required>
                                <option value="">เลือกลูกค้า</option>
                                <?php while($customer = mysqli_fetch_assoc($customers_result)): ?>
                                    <option value="<?php echo $customer['CustomerID']; ?>"
                                            <?php if($customer['CustomerID'] == $package['CustomerID']) echo 'selected'; ?>>
                                        <?php echo $customer['Name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">รายละเอียดพัสดุ <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="3" required><?php echo $package['Description']; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="weight" class="form-label">น้ำหนัก (kg) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="weight" name="weight" 
                                   value="<?php echo $package['Weight']; ?>"
                                   step="0.01" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label for="dimensions" class="form-label">ขนาด</label>
                            <input type="text" class="form-control" id="dimensions" name="dimensions"
                                   value="<?php echo $package['Dimensions']; ?>">
                        </div>

                        <div class="mb-3">
                            <label for="shipping_cost" class="form-label">ค่าจัดส่ง <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="shipping_cost" name="shipping_cost"
                                   value="<?php echo $package['ShippingCost']; ?>"
                                   step="0.01" min="0" required>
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