<?php
session_start();
include '../config/config.php';

if(isset($_POST['signup'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // ตรวจสอบ username ซ้ำ
    $check = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    if($check->get_result()->num_rows > 0) {
        $error = "ชื่อผู้ใช้นี้มีอยู่ในระบบแล้ว";
    } else {
        $sql = "INSERT INTO users (username, password, first_name, last_name, email, phone) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $username, $password, $first_name, $last_name, $email, $phone);
        
        if($stmt->execute()) {
            // สร้าง Session สำหรับแสดงข้อความสำเร็จ
            $_SESSION['signup_success'] = true;
            $_SESSION['user_name'] = $first_name . ' ' . $last_name;
            
            // ส่งไปหน้า login พร้อมข้อความสำเร็จ
            header("Location: login.php?signup=success");
            exit();
        } else {
            $error = "เกิดข้อผิดพลาด กรุณาลองใหม่";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สมัครสมาชิก - Honda</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(45deg, #1a1a1a, #e11d3f);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .signup-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        .signup-container h2 {
            text-align: center;
            color: #1a1a1a;
            margin-bottom: 2rem;
            font-size: 2rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #e11d3f;
            outline: none;
            box-shadow: 0 0 0 3px rgba(225, 29, 63, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 1rem;
            background: #e11d3f;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 1rem;
        }

        .btn-login:hover {
            background: #c41835;
        }

        .error-message {
            background: #fff3f3;
            color: #e11d3f;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #e11d3f;
        }

        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #666;
        }

        .login-link a {
            color: #e11d3f;
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* ไอคอนสำหรับ input fields */
        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        .input-with-icon {
            padding-left: 35px;
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .signup-container {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="signup-container">
        <h2>สมัครสมาชิก</h2>
        
        <?php if(isset($error)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> ชื่อ</label>
                    <input type="text" name="first_name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-user"></i> นามสกุล</label>
                    <input type="text" name="last_name" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-user-circle"></i> ชื่อผู้ใช้</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock"></i> รหัสผ่าน</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope"></i> อีเมล</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-phone"></i> เบอร์โทรศัพท์</label>
                <input type="tel" name="phone" class="form-control" pattern="[0-9]{10}" title="กรุณากรอกเบอร์โทร 10 หลัก" required>
            </div>

            <button type="submit" name="signup" class="btn-login">
                <i class="fas fa-user-plus"></i> สมัครสมาชิก
            </button>

            <div class="login-link">
                มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบ</a>
            </div>
        </form>
    </div>

    <script>
    document.querySelector('input[name="phone"]').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
        if(this.value.length > 10) {
            this.value = this.value.slice(0, 10);
        }
    });
    </script>

    <?php include 'footer.php'; ?>
</body>
</html>