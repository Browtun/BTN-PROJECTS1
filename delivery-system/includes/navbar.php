<?php
// includes/navbar.php

// Get current page for active menu
$current_uri = $_SERVER['REQUEST_URI'];
?>
<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center" href="/delivery-system/index.php">
            <i class="bi bi-box-seam fs-4 me-2"></i>
            <span class="d-none d-sm-inline">ระบบจัดการขนส่งพัสดุ</span>
            <span class="d-inline d-sm-none">ระบบจัดส่ง</span>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu Items -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_uri == '/delivery-system/index.php' ? 'active' : ''; ?>" 
                       href="/delivery-system/index.php">
                        <i class="bi bi-house-door me-1"></i>
                        <span>หน้าแรก</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo strpos($current_uri, '/customers/') !== false ? 'active' : ''; ?>" 
                       href="/delivery-system/pages/customers/index.php">
                        <i class="bi bi-people me-1"></i>
                        <span>ลูกค้า</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo strpos($current_uri, '/packages/') !== false ? 'active' : ''; ?>" 
                       href="/delivery-system/pages/packages/index.php">
                        <i class="bi bi-box me-1"></i>
                        <span>พัสดุ</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo strpos($current_uri, '/shipments/') !== false ? 'active' : ''; ?>" 
                       href="/delivery-system/pages/shipments/index.php">
                        <i class="bi bi-truck me-1"></i>
                        <span>การจัดส่ง</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo strpos($current_uri, '/employees/') !== false ? 'active' : ''; ?>" 
                       href="/delivery-system/pages/employees/index.php">
                        <i class="bi bi-person-badge me-1"></i>
                        <span>พนักงาน</span>
                    </a>
                </li>
            </ul>

            <!-- User Menu -->
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>
                        <span>ผู้ใช้งาน</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-gear me-2"></i>ตั้งค่า
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="/delivery-system/logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i>ออกจากระบบ
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Breadcrumb -->
<div class="bg-light py-2">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="/delivery-system/index.php"><i class="bi bi-house-door"></i></a>
                </li>
                <?php if ($current_page): ?>
                    <li class="breadcrumb-item active"><?php echo $current_page; ?></li>
                <?php endif; ?>
            </ol>
        </nav>
    </div>
</div>