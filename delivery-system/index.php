<?php
require_once 'config/db.php';
require_once 'includes/header.php';
require_once 'includes/navbar.php';

// Get counts
$customerCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM customers"))['count'];
$packageCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM packages"))['count'];
$shipmentCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM shipments"))['count'];
$employeeCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM deliveryemployees"))['count'];

// Get recent shipments
$recentShipments = mysqli_query($conn, "
    SELECT s.*, p.Description, c.Name as CustomerName, e.EmployeeName
    FROM shipments s
    JOIN packages p ON s.PackageID = p.PackageID
    JOIN customers c ON p.CustomerID = c.CustomerID
    JOIN deliveryemployees e ON s.EmployeeID = e.EmployeeID
    ORDER BY s.ShippingDate DESC LIMIT 5
");

// Get delivery success rate
$stats = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN Status = 'สำเร็จ' THEN 1 ELSE 0 END) as success
    FROM shipments
"))
?>

<div class="container py-4">
    <div class="row">
        <!-- Dashboard Stats -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary h-100 py-2">
                <div class="card-body">
                    <div class="text-center">
                        <i class="bi bi-people fs-1 text-primary mb-2"></i>
                        <div class="h5 mb-0 font-weight-bold">ลูกค้าทั้งหมด</div>
                        <div class="h2 mb-0 font-weight-bold text-primary"><?php echo $customerCount; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success h-100 py-2">
                <div class="card-body">
                    <div class="text-center">
                        <i class="bi bi-box fs-1 text-success mb-2"></i>
                        <div class="h5 mb-0 font-weight-bold">พัสดุทั้งหมด</div>
                        <div class="h2 mb-0 font-weight-bold text-success"><?php echo $packageCount; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info h-100 py-2">
                <div class="card-body">
                    <div class="text-center">
                        <i class="bi bi-truck fs-1 text-info mb-2"></i>
                        <div class="h5 mb-0 font-weight-bold">การจัดส่งทั้งหมด</div>
                        <div class="h2 mb-0 font-weight-bold text-info"><?php echo $shipmentCount; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning h-100 py-2">
                <div class="card-body">
                    <div class="text-center">
                        <i class="bi bi-person-badge fs-1 text-warning mb-2"></i>
                        <div class="h5 mb-0 font-weight-bold">พนักงานทั้งหมด</div>
                        <div class="h2 mb-0 font-weight-bold text-warning"><?php echo $employeeCount; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Shipments -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> การจัดส่งล่าสุด</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>วันที่</th>
                                    <th>พัสดุ</th>
                                    <th>ลูกค้า</th>
                                    <th>พนักงาน</th>
                                    <th>สถานะ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($shipment = mysqli_fetch_assoc($recentShipments)): ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y', strtotime($shipment['ShippingDate'])); ?></td>
                                        <td><?php echo $shipment['Description']; ?></td>
                                        <td><?php echo $shipment['CustomerName']; ?></td>
                                        <td><?php echo $shipment['EmployeeName']; ?></td>
                                        <td>
                                            <span class="badge <?php 
                                                echo $shipment['Status'] == 'สำเร็จ' ? 'bg-success' : 
                                                    ($shipment['Status'] == 'กำลังจัดส่ง' ? 'bg-warning' : 'bg-danger'); 
                                            ?>">
                                                <?php echo $shipment['Status']; ?>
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

        <!-- Delivery Stats -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> สถิติการจัดส่ง</h5>
                </div>
                <div class="card-body text-center">
                    <?php
                    $successRate = ($stats['total'] > 0) ? 
                        round(($stats['success'] / $stats['total']) * 100, 1) : 0;
                    ?>
                    <div class="display-4 text-success mb-3"><?php echo $successRate; ?>%</div>
                    <p class="mb-0">อัตราการจัดส่งสำเร็จ</p>
                    <div class="progress mt-3">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: <?php echo $successRate; ?>%">
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="mb-1">การจัดส่งสำเร็จ: <?php echo $stats['success']; ?> ครั้ง</p>
                        <p class="mb-1">การจัดส่งทั้งหมด: <?php echo $stats['total']; ?> ครั้ง</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>