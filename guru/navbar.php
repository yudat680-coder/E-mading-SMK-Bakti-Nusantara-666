<?php
// Get current page name for active menu highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Sidebar Navigation -->
<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="dashboard.php" class="b-brand text-primary">
                E-Mading Digital
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item pc-caption">
                    <label>Dashboard</label>
                    <i class="fas fa-tachometer-alt"></i>
                </li>
                <li class="pc-item <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                    <a href="dashboard.php" class="pc-link">
                        <span class="pc-micon"><i class="fas fa-tachometer-alt"></i></span>
                        <span class="pc-mtext">Dashboard</span>
                    </a>
                </li>
                
                <li class="pc-item pc-caption">
                    <label>Artikel</label>
                    <i class="fas fa-file-text"></i>
                </li>
                <li class="pc-item <?php echo ($current_page == 'create-article.php') ? 'active' : ''; ?>">
                    <a href="create-article.php" class="pc-link">
                        <span class="pc-micon"><i class="fas fa-edit"></i></span>
                        <span class="pc-mtext">Buat Artikel</span>
                    </a>
                </li>
                <li class="pc-item <?php echo ($current_page == 'my-articles.php') ? 'active' : ''; ?>">
                    <a href="my-articles.php" class="pc-link">
                        <span class="pc-micon"><i class="fas fa-file-text"></i></span>
                        <span class="pc-mtext">Artikel Saya</span>
                    </a>
                </li>
                <li class="pc-item <?php echo ($current_page == 'moderate.php') ? 'active' : ''; ?>">
                    <a href="moderate.php" class="pc-link">
                        <span class="pc-micon"><i class="fas fa-check"></i></span>
                        <span class="pc-mtext">Moderasi Artikel</span>
                    </a>
                </li>
                
                <li class="pc-item pc-caption">
                    <label>Akun</label>
                    <i class="fas fa-user"></i>
                </li>
                <li class="pc-item <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">
                    <a href="profile.php" class="pc-link">
                        <span class="pc-micon"><i class="fas fa-user"></i></span>
                        <span class="pc-mtext">Profil Saya</span>
                    </a>
                </li>
                <li class="pc-item">
                    <a href="../index.php" class="pc-link">
                        <span class="pc-micon"><i class="fas fa-globe"></i></span>
                        <span class="pc-mtext">Lihat Website</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Top Header -->
<header class="pc-header">
    <div class="header-wrapper">
        <div class="me-auto pc-mob-drp">
            <ul class="list-unstyled">
                <li class="pc-h-item header-mobile-collapse">
                    <a href="#" class="pc-head-link head-link-secondary ms-0" id="sidebar-hide">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="ms-auto">
            <ul class="list-unstyled">
                <li class="dropdown pc-h-item header-user-profile">
                    <?php
                    // Get user profile for header
                    $user_stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
                    $user_stmt->execute([$_SESSION['user_id']]);
                    $user = $user_stmt->fetch();
                    ?>
                    <a class="pc-head-link head-link-primary dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#" role="button">
                        <?php if (!empty($user['avatar']) && file_exists('../uploads/'.$user['avatar'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($user['avatar']); ?>" alt="user-image" class="user-avtar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;" />
                        <?php else: ?>
                            <div class="user-avtar" style="width: 40px; height: 40px; border-radius: 50%; background: #4680ff; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 18px;">
                                <?php echo strtoupper(substr($user['nama'], 0, 1)); ?>
                            </div>
                        <?php endif; ?>
                    </a>
                    <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                        <div class="dropdown-header">
                            <h4>Selamat Datang, <span class="small text-muted"><?php echo $_SESSION['user_name']; ?></span></h4>
                            <p class="text-muted">Guru</p>
                            <hr />
                            <a href="profile.php" class="dropdown-item">
                                <i class="fas fa-user"></i>
                                <span>Profil Saya</span>
                            </a>
                            <a href="../logout.php" class="dropdown-item">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</header>
