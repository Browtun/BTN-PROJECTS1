<?php
session_start();
include '../config/config.php';

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['first_name'] = $user['first_name'];
        
        header("Location: index.php");
        exit();
    } else {
        $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
    <!-- เพิ่มในส่วน HTML ของหน้า login.php -->
<?php if(isset($_GET['signup']) && $_GET['signup'] == 'success'): ?>
    <div class="success-message">
        <i class="fas fa-check-circle"></i>
        สมัครสมาชิกสำเร็จ! คุณ <?php echo $_SESSION['user_name']; ?> 
        กรุณาเข้าสู่ระบบ
    </div>
<?php endif; ?>
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ - Honda</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .btn-login {
            width: 100%;
            padding: 0.75rem;
            background: #e11d3f;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .error-message {
            color: red;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="login-container">
        <h2>เข้าสู่ระบบ</h2>
        
        <?php if(isset($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>ชื่อผู้ใช้</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="form-group">
                <label>รหัสผ่าน</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" name="login" class="btn-login">เข้าสู่ระบบ</button>

            <p style="text-align: center; margin-top: 1rem;">
                ยังไม่มีบัญชี? <a href="signup.php">สมัครสมาชิก</a>
            </p>
        </form>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>