<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate inputs
    $firstName = sanitizeInput($_POST['first_name']);
    $lastName = sanitizeInput($_POST['last_name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = sanitizeInput($_POST['phone']);
    $address = sanitizeInput($_POST['address']);

    // Check if required fields are empty
    if (empty($firstName) || empty($lastName) || empty($email) || empty($phone)) {
        $error = 'กรุณากรอกข้อมูลให้ครบถ้วน';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'รูปแบบอีเมลไม่ถูกต้อง';
    } else {
        try {
            // Prepare the SQL query to insert data into the customers table
            $stmt = $pdo->prepare("INSERT INTO customers (First_Name, Last_Name, Phone_Number, Email, Address) VALUES (?, ?, ?, ?, ?)");
            // Execute the query with the provided form data
            $stmt->execute([$firstName, $lastName, $phone, $email, $address]);
            $success = 'ลงทะเบียนสำเร็จ';
        } catch(PDOException $e) {
            // Catch and display any errors that occur
            $error = 'เกิดข้อผิดพลาดในการลงทะเบียน: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'ลงทะเบียนลูกค้า';
include '../includes/header.php';
?>

<div class="container">
    <h1>ลงทะเบียนลูกค้า</h1>
    
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>ชื่อ</label>
            <input type="text" name="first_name" required>
        </div>
        <div class="form-group">
            <label>นามสกุล</label>
            <input type="text" name="last_name" required>
        </div>
        <div class="form-group">
            <label>อีเมล</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>เบอร์โทรศัพท์</label>
            <input type="tel" name="phone" required>
        </div>
        <div class="form-group">
            <label>ที่อยู่</label>
            <textarea name="address"></textarea>
        </div>
        <button type="submit" class="btn">ลงทะเบียน</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
