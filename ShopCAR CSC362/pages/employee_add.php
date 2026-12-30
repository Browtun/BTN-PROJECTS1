<?php
include '../config/config.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email']; // Email field
    $position = $_POST['position'];
    $salary = $_POST['salary']; // Salary field

    // ตรวจสอบเงินเดือนว่าเป็นตัวเลขหรือไม่
    if (!is_numeric($salary)) {
        echo "กรุณากรอกเงินเดือนเป็นตัวเลข";
        exit();
    }

    // Insert the new employee into the database
    $sql = "INSERT INTO employees (First_Name, Last_Name, Phone, Email, Position, Salary) 
            VALUES ('$first_name', '$last_name', '$phone', '$email', '$position', '$salary')";
    
    if ($conn->query($sql) === TRUE) {
        // Redirect to employee list page after success
        header('Location: employees.php'); 
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มพนักงาน - Honda</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333;
        }

        header {
            background: #1a1a1a;
            padding: 1rem 2rem;
            color: white;
        }

        .form-container {
            max-width: 600px;
            margin: 2rem auto;
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            font-size: 1.5rem;
            color: #1a1a1a;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #555;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            margin-top: 0.5rem;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #e11d3f;
            outline: none;
        }

        .btn {
            background-color: #e11d3f;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            text-align: center;
            width: 100%;
            border: none;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #c41835;
        }

        footer {
            background: #1a1a1a;
            color: white;
            padding: 1rem 2rem;
            text-align: center;
        }

        footer a {
            color: white;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="../assets/images/logo.png" alt="Honda Logo" style="max-width: 150px;">
        </div>
    </header>

    <main>
        <div class="form-container">
            <h2>เพิ่มพนักงานใหม่</h2>
            <form action="employee_add.php" method="POST">
                <div class="form-group">
                    <label for="first_name">ชื่อ:</label>
                    <input type="text" id="first_name" name="first_name" required>
                </div>
                <div class="form-group">
                    <label for="last_name">นามสกุล:</label>
                    <input type="text" id="last_name" name="last_name" required>
                </div>
                <div class="form-group">
                    <label for="phone">เบอร์โทร:</label>
                    <input type="text" id="phone" name="phone" required>
                </div>
                <div class="form-group">
                    <label for="position">ตำแหน่ง:</label>
                    <select id="position" name="position" required>
                        <option value="พนักงานขาย">พนักงานขาย</option>
                        <option value="พนักงานบริการ">พนักงานบริการ</option>
                        <option value="ผู้จัดการ">ผู้จัดการ</option>
                        <!-- Add more positions as needed -->
                    </select>
                </div>
                <div class="form-group">
                    <label for="email">อีเมล:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="salary">เงินเดือน:</label>
                    <input type="number" id="salary" name="salary" step="0.01" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn">เพิ่มพนักงาน</button>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <p>© 2024 Honda Thailand. สงวนลิขสิทธิ์</p>
    </footer>
</body>
</html>
