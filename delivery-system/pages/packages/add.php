<?php
// pages/packages/add.php
require_once '../../config/db.php';
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// ดึงข้อมูลลูกค้าทั้งหมดเพื่อแสดงใน dropdown
$customers_sql = "SELECT * FROM customers ORDER BY Name";
$customers_result = mysqli_query($conn, $customers_sql);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $weight = mysqli_real_escape_string($conn, $_POST['weight']);
    $dimensions = mysqli_real_escape_string($conn, $_POST['dimensions']);
    $shipping_cost = mysqli_real_escape_string($conn, $_POST['shipping_cost']);
    $customer_id = mysqli_real_escape_string($conn, $_POST['customer_id']);
    
    $sql = "INSERT INTO packages (Description, Weight, Dimensions, ShippingCost, CustomerID) 
            VALUES ('$description', '$weight', '$dimensions', '$shipping_cost', '$customer_id')";
            
    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('เพิ่มข้อมูลพัสดุสำเร็จ');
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
                    <h4 class="mb-0"><i class="bi bi-box"></i> เพิ่มพัสดุใหม่</h4>
                </div>
                <div class="card-body">
                    <form action="" method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="customer_id" class="form-label">ลูกค้า <span class="text-danger">*</span></label>
                            <select class="form-select" id="customer_id" name="customer_id" required>
                                <option value="">เลือกลูกค้า</option>
                                <?php while($customer = mysqli_fetch_assoc($customers_result)): ?>
                                    <option value="<?php echo $customer['CustomerID']; ?>">
                                        <?php echo $customer['Name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <div class="invalid-feedback">
                                กรุณาเลือกลูกค้า
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">รายละเอียดพัสดุ <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                            <div class="invalid-feedback">
                                กรุณากรอกรายละเอียดพัสดุ
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="weight" class="form-label">น้ำหนัก (kg) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="weight" name="weight" 
                                   step="0.01" min="0" required>
                            <div class="invalid-feedback">
                                กรุณากรอกน้ำหนัก
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="dimensions" class="form-label">ขนาด (กว้าง x ยาว x สูง)</label>
                            <input type="text" class="form-control" id="dimensions" name="dimensions" 
                                   placeholder="เช่น 30 x 40 x 20">
                        </div>

                        <div class="mb-3">
                            <label for="shipping_cost" class="form-label">ค่าจัดส่ง <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="shipping_cost" name="shipping_cost" 
                                   step="0.01" min="0" required>
                            <div class="invalid-feedback">
                                กรุณากรอกค่าจัดส่ง
                            </div>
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