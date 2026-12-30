# ระบบจัดการขนส่งพัสดุ (Delivery Management System)

ระบบจัดการขนส่งพัสดุที่ช่วยในการจัดการข้อมูลลูกค้า พัสดุ การจัดส่ง และพนักงานจัดส่ง

## คุณสมบัติ

- จัดการข้อมูลลูกค้า (เพิ่ม/แก้ไข/ลบ)
- จัดการข้อมูลพัสดุ
- จัดการการจัดส่ง
- จัดการข้อมูลพนักงาน
- ติดตามสถานะการจัดส่ง
- รายงานและสถิติ

## การติดตั้ง

1. ติดตั้ง XAMPP หรือ WAMP Server
2. นำโค้ดไปวางในโฟลเดอร์ htdocs
3. นำเข้าฐานข้อมูล SQL ผ่าน phpMyAdmin
4. แก้ไขการเชื่อมต่อฐานข้อมูลในไฟล์ config/db.php

## โครงสร้างโฟลเดอร์

```
delivery-system/
├── config/
│   └── db.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── navbar.php
├── css/
│   └── style.css
├── js/
│   └── script.js
├── pages/
│   ├── customers/
│   ├── packages/
│   ├── shipments/
│   └── employees/
└── index.php
```

## การใช้งาน

1. เปิดเบราว์เซอร์และไปที่ http://localhost/delivery-system
2. ระบบประกอบด้วยเมนูหลัก:
   - หน้าหลัก (Dashboard)
   - จัดการลูกค้า
   - จัดการพัสดุ
   - จัดการการจัดส่ง
   - จัดการพนักงาน

## เทคโนโลยีที่ใช้

- PHP 8.3.1
- MySQL 5.7.24
- Bootstrap 5.3.2
- JavaScript

## ผู้พัฒนา

พัฒนาโดย [ชื่อของคุณ]

## License

MIT License