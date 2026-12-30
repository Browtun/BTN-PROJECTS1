<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $message = sanitizeInput($_POST['message']);

    if (empty($name) || empty($email) || empty($message)) {
        $error = 'กรุณากรอกข้อมูลให้ครบถ้วน';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'รูปแบบอีเมลไม่ถูกต้อง';
    } else {
        // In a real-world scenario, you'd implement email sending or message logging
        $success = 'ข้อความของคุณถูกส่งเรียบร้อย เราจะติดต่อกลับโดยเร็วที่สุด';
    }
}

$pageTitle = 'ติดต่อเรา';
include '../includes/header.php';
?>

<div class="container">
    <h1>ติดต่อ Honda Thailand</h1>
    
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="contact-info">
        <h2>ข้อมูลการติดต่อ</h2>
        <p>เบอร์โทรศัพท์: 02-XXX-XXXX</p>
        <p>อีเมล: contact@honda.co.th</p>
        <p>ที่อยู่: 129 อาคารเอ็กเชน ทาวเวอร์ ชั้น 10 ถนนสุขุมวิท แขวงคลองเตย เขตวัฒนา กรุงเทพมหานคร 10110</p>
    </div>

    <form method="POST" action="">
        <div class="form-group">
            <label>ชื่อ-นามสกุล</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>อีเมล</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>ข้อความ</label>
            <textarea name="message" required></textarea>
        </div>
        <button type="submit" class="btn">ส่งข้อความ</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>