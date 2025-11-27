<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-header">
        <a href="dashboard.php" class="sidebar-brand d-flex align-items-center">
            E-Mading Digital
        </a>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Dashboard</div>
        <div class="nav-item">
            <a href="dashboard.php" class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>Dashboard
            </a>
        </div>
        
        <div class="nav-section">Manajemen</div>
        <div class="nav-item">
            <a href="users.php" class="nav-link <?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>Kelola Users
            </a>
        </div>
        <div class="nav-item">
            <a href="articles.php" class="nav-link <?php echo $current_page == 'articles.php' ? 'active' : ''; ?>">
                <i class="fas fa-newspaper"></i>Kelola Artikel
            </a>
        </div>
        <div class="nav-item">
            <a href="categories.php" class="nav-link <?php echo $current_page == 'categories.php' ? 'active' : ''; ?>">
                <i class="fas fa-tags"></i>Kelola Kategori
            </a>
        </div>
        <div class="nav-item">
            <a href="reports.php" class="nav-link <?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar"></i>Laporan
            </a>
        </div>
        
        <div class="nav-section">Akun</div>
        <div class="nav-item">
            <a href="profile.php" class="nav-link <?php echo $current_page == 'profile.php' ? 'active' : ''; ?>">
                <i class="fas fa-user"></i>Profil Saya
            </a>
        </div>
        <div class="nav-item">
            <a href="../index.php" class="nav-link">
                <i class="fas fa-globe"></i>Lihat Website
            </a>
        </div>
    </nav>
</div>
