<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'guru') {
    header('Location: ../login.php');
    exit;
}

// Get user profile
$user_stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
$user_stmt->execute([$_SESSION['user_id']]);
$user = $user_stmt->fetch();

$article_id = $_GET['id'] ?? '';
if (!$article_id) {
    header('Location: moderate.php');
    exit;
}

$stmt = $pdo->prepare("SELECT a.*, u.nama, k.nama_kategori FROM artikel a JOIN users u ON a.id_user = u.id_user JOIN kategori k ON a.id_kategori = k.id_kategori WHERE a.id_artikel = ?");
$stmt->execute([$article_id]);
$article = $stmt->fetch();

if (!$article) {
    header('Location: moderate.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Lihat Artikel | E-Mading</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="icon" href="../assets/images/logoikon/baknews.png" type="image/x-icon" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" />
    <link rel="stylesheet" href="../dist/assets/fonts/tabler-icons.min.css" />
    <link rel="stylesheet" href="../dist/assets/css/style.css" />
    <link rel="stylesheet" href="../dist/assets/css/style-preset.css" />
    <link rel="stylesheet" href="assets/css/animations.css" />
    <style>
        .pc-sidebar .pc-navbar .pc-item .pc-link:hover,
        .pc-sidebar .pc-navbar .pc-item.active .pc-link {
            background-color: #e3f2fd !important;
        }
        .pc-sidebar .pc-navbar .pc-item .pc-link:hover .pc-micon,
        .pc-sidebar .pc-navbar .pc-item .pc-link:hover .pc-micon i,
        .pc-sidebar .pc-navbar .pc-item .pc-link:hover .pc-mtext,
        .pc-sidebar .pc-navbar .pc-item.active .pc-link .pc-micon,
        .pc-sidebar .pc-navbar .pc-item.active .pc-link .pc-micon i,
        .pc-sidebar .pc-navbar .pc-item.active .pc-link .pc-mtext {
            color: #2196f3 !important;
        }
        .pc-sidebar .pc-navbar .pc-item .pc-link::before,
        .pc-sidebar .pc-navbar .pc-item.active .pc-link::before {
            display: none !important;
        }
        .pc-sidebar .pc-navbar .pc-item.pc-caption > i {
            display: none !important;
        }
    </style>
</head>
<body>
    <nav class="pc-sidebar">
        <div class="navbar-wrapper">
            <div class="m-header">
                <a href="dashboard.php" class="b-brand text-primary">
                    <img src="../assets/images/logoikon/baknews.png" alt="Logo" style="max-width: 150px; height: auto;" />
                </a>
            </div>
            <div class="navbar-content">
                <ul class="pc-navbar">
                    <li class="pc-item pc-caption">
                        <label>Dashboard</label>
                        <i class="fas fa-tachometer-alt"></i>
                    </li>
                    <li class="pc-item">
                        <a href="dashboard.php" class="pc-link">
                            <span class="pc-micon"><i class="fas fa-tachometer-alt"></i></span>
                            <span class="pc-mtext">Dashboard</span>
                        </a>
                    </li>
                    <li class="pc-item pc-caption">
                        <label>Artikel</label>
                        <i class="fas fa-file-text"></i>
                    </li>
                    <li class="pc-item">
                        <a href="create-article.php" class="pc-link">
                            <span class="pc-micon"><i class="fas fa-edit"></i></span>
                            <span class="pc-mtext">Buat Artikel</span>
                        </a>
                    </li>
                    <li class="pc-item">
                        <a href="my-articles.php" class="pc-link">
                            <span class="pc-micon"><i class="fas fa-file-text"></i></span>
                            <span class="pc-mtext">Artikel Saya</span>
                        </a>
                    </li>
                    <li class="pc-item">
                        <a href="moderate.php" class="pc-link">
                            <span class="pc-micon"><i class="fas fa-check"></i></span>
                            <span class="pc-mtext">Moderasi Artikel</span>
                        </a>
                    </li>
                    <li class="pc-item pc-caption">
                        <label>Akun</label>
                        <i class="fas fa-user"></i>
                    </li>
                    <li class="pc-item">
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

    <div class="pc-container">
        <div class="pc-content">
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h5 class="m-b-10">Detail Artikel</h5>
                            </div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="moderate.php">Moderasi</a></li>
                                <li class="breadcrumb-item" aria-current="page">Detail Artikel</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5><?php echo htmlspecialchars($article['judul']); ?></h5>
                            <small class="text-muted">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($article['nama']); ?> | 
                                <i class="fas fa-tag"></i> <?php echo htmlspecialchars($article['nama_kategori']); ?> | 
                                <i class="fas fa-calendar"></i> <?php echo date('d/m/Y H:i', strtotime($article['tanggal'])); ?>
                            </small>
                        </div>
                        <div class="card-body">
                            <?php if($article['gambar']): ?>
                            <div class="mb-4 text-center">
                                <img src="../<?php echo $article['gambar']; ?>" class="img-fluid rounded" style="max-height: 400px;" />
                            </div>
                            <?php endif; ?>
                            <div class="article-content">
                                <?php echo nl2br(htmlspecialchars($article['konten'])); ?>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="moderate.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali ke Moderasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../dist/assets/js/plugins/popper.min.js"></script>
    <script src="../dist/assets/js/plugins/simplebar.min.js"></script>
    <script src="../dist/assets/js/plugins/bootstrap.min.js"></script>
    <script src="../dist/assets/js/config.js"></script>
    <script src="../dist/assets/js/pcoded.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarHide = document.getElementById('sidebar-hide');
            if (sidebarHide) {
                sidebarHide.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.body.classList.toggle('pc-sidebar-hide');
                });
            }
        });
    </script>
</body>
</html>
