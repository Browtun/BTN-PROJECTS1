<?php
// pages/shipments/tracking.php
require_once '../../config/db.php';
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// ดึงข้อมูลการจัดส่งพร้อมข้อมูลที่เกี่ยวข้อง
$sql = "SELECT s.*, 
        p.Description as PackageDescription, 
        p.Weight,
        p.Dimensions,
        c.Name as CustomerName,
        c.Address as CustomerAddress,
        c.PhoneNumber as CustomerPhone,
        e.EmployeeName,
        e.EmployeePhone
        FROM shipments s
        JOIN packages p ON s.PackageID = p.PackageID
        JOIN customers c ON p.CustomerID = c.CustomerID
        JOIN deliveryemployees e ON s.EmployeeID = e.EmployeeID
        WHERE s.ShipmentID = '$id'";

$result = mysqli_query($conn, $sql);
$shipment = mysqli_fetch_assoc($result);

if (!$shipment) {
    echo "<script>
            alert('ไม่พบข้อมูลการจัดส่ง');
            window.location.href = 'index.php';
          </script>";
    exit();
}
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-geo-alt"></i> ติดตามการจัดส่ง #<?php echo $shipment['ShipmentID']; ?>
                    </h4>
                </div>
                <div class="card-body">
                    <!-- สถานะการจัดส่ง -->
                    <div class="text-center mb-4">
                        <h3>สถานะ: 
                            <span class="badge <?php 
                                echo $shipment['Status'] == 'สำเร็จ' ? 'bg-success' : 
                                    ($shipment['Status'] == 'กำลังจัดส่ง' ? 'bg-warning' : 'bg-danger'); 
                            ?>">
                                <?php echo $shipment['Status']; ?>
                            </span>
                        </h3>
                        <p class="text-muted">
                            อัพเดทล่าสุด: <?php echo date('d/m/Y', strtotime($shipment['ShippingDate'])); ?>
                        </p>
                    </div>

                    <!-- ข้อมูลพัสดุ -->
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="bi bi-box"></i> ข้อมูลพัสดุ</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>รายละเอียด:</strong> <?php echo $shipment['PackageDescription']; ?></p>
                                    <p><strong>น้ำหนัก:</strong> <?php echo $shipment['Weight']; ?> kg</p>
                                    <p><strong>ขนาด:</strong> <?php echo $shipment['Dimensions']; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ข้อมูลผู้รับ -->
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="bi bi-person"></i> ข้อมูลผู้รับ</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>ชื่อ:</strong> <?php echo $shipment['CustomerName']; ?></p>
                            <p><strong>ที่อยู่:</strong> <?php echo $shipment['CustomerAddress']; ?></p>
                            <p><strong>เบอร์โทร:</strong> <?php echo $shipment['CustomerPhone']; ?></p>
                        </div>
                    </div>

                    <!-- ข้อมูลพนักงานจัดส่ง -->
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="bi bi-person-badge"></i> พนักงานจัดส่ง</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>ชื่อ:</strong> <?php echo $shipment['EmployeeName']; ?></p>
                            <p><strong>เบอร์โทร:</strong> <?php echo $shipment['EmployeePhone']; ?></p>
                        </div>
                    </div>

                    <div class="d-grid">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> กลับไปหน้ารายการจัดส่ง
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>