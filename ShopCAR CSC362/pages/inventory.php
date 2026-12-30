<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

// Fetch all cars including sold ones
$stmt = $pdo->query("SELECT * FROM cars");
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'คลังสินค้า Honda';
include '../includes/header.php';
?>

<div class="container">
    <h1>คลังสินค้ารถยนต์</h1>
    <table class="inventory-table">
        <thead>
            <tr>
                <th>รหัสรถ</th>
                <th>รุ่น</th>
                <th>ปี</th>
                <th>สี</th>
                <th>ราคา</th>
                <th>สถานะ</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($cars as $car): ?>
                <tr>
                    <td><?php echo $car['car_id']; ?></td>
                    <td><?php echo htmlspecialchars($car['model']); ?></td>
                    <td><?php echo $car['year']; ?></td>
                    <td><?php echo htmlspecialchars($car['color']); ?></td>
                    <td><?php echo number_format($car['price'], 2); ?> บาท</td>
                    <td><?php echo $car['status'] === 'available' ? 'พร้อมขาย' : 'ขายแล้ว'; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>