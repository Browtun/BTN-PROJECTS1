<?php
include '../config/config.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ตรวจสอบการส่งข้อมูลจากฟอร์ม
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // รับค่าจากฟอร์มพร้อมตรวจสอบ
    $serviceType = isset($_POST['serviceType']) ? $_POST['serviceType'] : '';
    $customerName = isset($_POST['customerName']) ? $_POST['customerName'] : '';
    $phoneNumber = isset($_POST['phoneNumber']) ? $_POST['phoneNumber'] : '';
    $carModel = isset($_POST['carModel']) ? $_POST['carModel'] : '';
    $employeeID = isset($_POST['employeeID']) ? $_POST['employeeID'] : '';
    $serviceDate = isset($_POST['serviceDate']) ? $_POST['serviceDate'] : '';
    $serviceTime = isset($_POST['serviceTime']) ? $_POST['serviceTime'] : '';
    $additionalDetails = isset($_POST['additionalDetails']) ? $_POST['additionalDetails'] : '';

    // ตรวจสอบค่าของ Car_ID ตามรุ่นรถที่เลือก
    $carID = null;
    switch ($carModel) {
        case 'Honda Civic':
            $carID = 1; // ตัวอย่างหมายเลข Car_ID สำหรับ Civic
            break;
        case 'Honda City':
            $carID = 2; // ตัวอย่างหมายเลข Car_ID สำหรับ Honda City
            break;
        case 'CR-V e:HEV RS':
            $carID = 3; // ตัวอย่างหมายเลข Car_ID สำหรับ Accord
            break;
        case 'Accord e:HEV RS':
            $carID = 4; // ตัวอย่างหมายเลข Car_ID สำหรับ CR-V
            break;
        default:
            $carID = null; // หรือกำหนดเป็น null หากไม่ได้เลือก
            break;
    }

    // ตรวจสอบว่ามีการเลือก Car_ID หรือไม่
    if ($carID === null || $employeeID === '') {
        echo "กรุณาเลือกข้อมูลให้ครบถ้วน";
        exit;
    }

    // ค่าของ Status สามารถตั้งค่าเป็น 'Pending' ก่อน
    $status = 'Pending';

    // SQL query เพื่อบันทึกการจองบริการ
    $sql = "INSERT INTO services (Car_ID, Employee_ID, Service_Date, Service_Type, Service_Details, Status) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissss", $carID, $employeeID, $serviceDate, $serviceType, $additionalDetails, $status);

    if ($stmt->execute()) {
        echo "การจองของท่านได้ถูกบันทึกเรียบร้อยแล้ว!";
    } else {
        echo "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . $stmt->error;
    }

    $stmt->close();
}

// ดึงข้อมูลพนักงาน
$sql_employees = "SELECT Employee_ID, First_Name, Last_Name FROM employees";
$result_employees = $conn->query($sql_employees);

// ดึงข้อมูลรุ่นรถ
$sql_cars = "SELECT Car_ID, Model FROM cars";
$result_cars = $conn->query($sql_cars);

// Fetch service history
$sql_history = "SELECT s.Service_Type, s.Service_Date, s.Status, 
               c.Model AS car_model,
               CONCAT(e.First_Name, ' ', e.Last_Name) AS emp_name
        FROM services s
        LEFT JOIN cars c ON s.Car_ID = c.Car_ID
        LEFT JOIN employees e ON s.Employee_ID = e.Employee_ID
        ORDER BY s.Service_Date DESC";
$result_history = $conn->query($sql_history);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จองบริการ - Honda Thailand</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #333;
            color: white;
            padding: 10px 0;
            text-align: center;
        }
        header h1 {
            margin: 0;
        }
        main {
            padding: 2rem;
        }
        .service-type-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
        }
        .service-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 22%;
            padding: 1rem;
            text-align: center;
        }
        .service-card img {
            max-width: 100%;
            border-radius: 8px;
        }
        .service-card h3 {
            margin-top: 1rem;
            font-size: 1.2rem;
        }
        .service-card p {
            font-size: 1rem;
            color: #555;
        }
        .booking-form {
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
        }
        .booking-form h2 {
            text-align: center;
            margin-bottom: 1rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
        }
        .btn-book {
            background-color: #28a745;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1.1rem;
        }
        .btn-book:hover {
            background-color: #218838;
        }
        .history-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
        }
        .history-table th, .history-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .history-table th {
            background-color: #f2f2f2;
        }
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 1rem 0;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <header>
        <h1>จองบริการ - Honda Thailand</h1>
    </header>

    <main>
        <!-- แบบฟอร์มจองบริการ -->
        <div id="bookingForm" class="booking-form">
            <h2>จองบริการ</h2>
            <form action="services.php" method="POST">
                <input type="hidden" id="serviceType" name="serviceType">
                
                <div class="form-group">
                    <label>ชื่อ-นามสกุล</label>
                    <input type="text" class="form-control" name="customerName" required>
                </div>

                <div class="form-group">
                    <label>เบอร์โทรศัพท์</label>
                    <input type="tel" class="form-control" name="phoneNumber" required>
                </div>

                <div class="form-group">
                    <label>รุ่นรถ</label>
                    <select class="form-control" name="carModel" required>
                        <option value="">เลือกรุ่นรถ</option>
                        <?php while ($row = $result_cars->fetch_assoc()) { ?>
                            <option value="<?php echo $row['Model']; ?>"><?php echo $row['Model']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>พนักงาน</label>
                    <select class="form-control" name="employeeID" required>
                        <option value="">เลือกพนักงาน</option>
                        <?php while ($row = $result_employees->fetch_assoc()) { ?>
                            <option value="<?php echo $row['Employee_ID']; ?>"><?php echo $row['First_Name'] . ' ' . $row['Last_Name']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>วันที่ต้องการรับบริการ</label>
                    <input type="date" class="form-control" name="serviceDate" required>
                </div>

                <div class="form-group">
                    <label>เวลาที่ต้องการรับบริการ</label>
                    <select class="form-control" name="serviceTime" required>
                        <option value="">เลือกเวลา</option>
                        <option value="09:00">09:00</option>
                        <option value="10:00">10:00</option>
                        <option value="11:00">11:00</option>
                        <option value="13:00">13:00</option>
                        <option value="14:00">14:00</option>
                        <option value="15:00">15:00</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>รายละเอียดเพิ่มเติม</label>
                    <textarea class="form-control" name="additionalDetails"></textarea>
                </div>

                <button type="submit" class="btn-book">จองบริการ</button>
            </form>
        </div>

        <!-- ตารางประวัติการบริการ -->
        <section id="historySection">
            <h2>ประวัติการบริการ</h2>
            <table class="history-table">
                <thead>
                    <tr>
                        <th>รุ่นรถ</th>
                        <th>พนักงาน</th>
                        <th>วันที่</th>
                        <th>สถานะ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result_history->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['car_model']; ?></td>
                            <td><?php echo $row['emp_name']; ?></td>
                            <td><?php echo $row['Service_Date']; ?></td>
                            <td><?php echo $row['Status']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>&copy; 2024 Honda Thailand</p>
    </footer>
</body>
</html>
