<div class="sidebar">
    <div class="logo">
        <img src="../../assets/images/logo.png" alt="Honda Logo">
    </div>
    <nav class="menu">
        <a href="../index.php" class="menu-item">
            <i class="fas fa-home"></i>
            <span>แดชบอร์ด</span>
        </a>
        <a href="cars.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'cars.php' ? 'active' : ''; ?>">
            <i class="fas fa-car"></i>
            <span>จัดการรถยนต์</span>
        </a>
        <a href="customers.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>จัดการลูกค้า</span>
        </a>
        <a href="employees.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'employees.php' ? 'active' : ''; ?>">
            <i class="fas fa-user-tie"></i>
            <span>จัดการพนักงาน</span>
        </a>
        <a href="sales.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'sales.php' ? 'active' : ''; ?>">
            <i class="fas fa-shopping-cart"></i>
            <span>การขาย</span>
        </a>
        <a href="services.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>">
            <i class="fas fa-tools"></i>
            <span>บริการ</span>
        </a>
    </nav>
</div>

<style>
.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: #1a1a1a;
    color: white;
    padding: 1rem;
}

.logo {
    text-align: center;
    padding: 1rem;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.logo img {
    max-width: 150px;
}

.menu-item {
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    margin: 0.5rem 0;
    transition: background 0.3s;
}

.menu-item:hover, .menu-item.active {
    background: #e11d3f;
}

.menu-item i {
    width: 20px;
    margin-right: 0.75rem;
}

.content-container {
    margin-left: 250px;
    padding: 2rem;
}
</style>