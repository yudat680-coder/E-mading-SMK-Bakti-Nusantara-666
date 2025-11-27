
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'guru') {
    header('Location: ../login.php');
    exit;
}

// Page configuration
$page_title = "Dashboard Guru";
$base_url = "../";

// Get user profile
$user_stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
$user_stmt->execute([$_SESSION['user_id']]);
$user = $user_stmt->fetch();

// Get guru's articles
$my_articles = $pdo->prepare("
    SELECT a.*, k.nama_kategori 
    FROM artikel a 
    JOIN kategori k ON a.id_kategori = k.id_kategori 
    WHERE a.id_user = ? 
    ORDER BY a.tanggal DESC
");
$my_articles->execute([$_SESSION['user_id']]);
$articles = $my_articles->fetchAll();

// Get pending articles for moderation
$pending_articles = $pdo->query("
    SELECT a.*, u.nama, k.nama_kategori 
    FROM artikel a 
    JOIN users u ON a.id_user = u.id_user 
    JOIN kategori k ON a.id_kategori = k.id_kategori 
    WHERE a.status = 'draft' AND u.role = 'siswa'
    ORDER BY a.tanggal DESC
")->fetchAll();

$stats = [];
$stats['my_articles'] = count($articles);
$stats['pending_moderation'] = count($pending_articles);
$stats['published'] = count(array_filter($articles, function($a) { return $a['status'] == 'publish'; }));

// Include header
include '../includes/dashboard-header.php';
?>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
            <img src="../assets/images/logoikon/baknews.png" alt="Logo" width="40" height="40" class="me-2">
            E-Mading Digital - Guru
        </a>
        
        <div class="d-flex align-items-center">
            <div class="dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                    <?php if (!empty($user['avatar']) && file_exists('../uploads/'.$user['avatar'])): ?>
                        <img src="../uploads/<?php echo htmlspecialchars($user['avatar']); ?>" alt="Avatar" width="32" height="32" class="rounded-circle me-2">
                    <?php else: ?>
                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white me-2" style="width: 32px; height: 32px; font-size: 14px;">
                            <?php echo strtoupper(substr($user['nama'], 0, 1)); ?>
                        </div>
                    <?php endif; ?>
                    <span class="text-white"><?php echo htmlspecialchars($user['nama']); ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i>Profil</a></li>
                    <li><a class="dropdown-item" href="../index.php"><i class="fas fa-home me-2"></i>Website</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="main-content">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col">
                <h2 class="mb-1">Dashboard Guru</h2>
                <p class="text-muted">Selamat datang di panel guru E-Mading Digital</p>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-lg-4 col-md-6">
                <div class="stats-card">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-primary bg-opacity-10 text-primary me-3">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div>
                            <div class="stats-number"><?php echo $stats['my_articles']; ?></div>
                            <div class="stats-label">Artikel Saya</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="stats-card">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-success bg-opacity-10 text-success me-3">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <div class="stats-number"><?php echo $stats['published']; ?></div>
                            <div class="stats-label">Published</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="stats-card">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-warning bg-opacity-10 text-warning me-3">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <div class="stats-number"><?php echo $stats['pending_moderation']; ?></div>
                            <div class="stats-label">Pending Review</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="action-card">
                    <h3><i class="fas fa-edit me-2"></i>Buat Artikel Baru</h3>
                    <p>Mulai menulis artikel untuk dibagikan kepada siswa dan komunitas sekolah</p>
                    <a href="create-article.php" class="btn btn-light">Mulai Menulis</a>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="action-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                    <h3><i class="fas fa-tasks me-2"></i>Moderasi Artikel</h3>
                    <p><?php echo $stats['pending_moderation']; ?> artikel siswa menunggu review dan persetujuan</p>
                    <a href="moderate.php" class="btn btn-light">Review Sekarang</a>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Artikel Saya</h5>
                        <a href="my-articles.php" class="btn btn-primary btn-sm">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        <?php if(empty($articles)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-newspaper" style="font-size: 3rem; color: #ccc;"></i>
                                <p class="text-muted mt-2">Belum ada artikel. <a href="create-article.php">Buat artikel pertama Anda</a></p>
                            </div>
                        <?php else: ?>
                            <?php foreach(array_slice($articles, 0, 5) as $article): ?>
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                <div class="me-3">
                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px;">
                                        <i class="fas fa-newspaper"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1"><?php echo htmlspecialchars($article['judul']); ?></h6>
                                    <small class="text-muted">
                                        <?php echo htmlspecialchars($article['nama_kategori']); ?> • 
                                        <?php echo date('d M Y', strtotime($article['tanggal'])); ?>
                                    </small>
                                </div>
                                <div class="text-end">
                                    <span class="badge <?php echo $article['status'] == 'publish' ? 'bg-success' : 'bg-warning'; ?> mb-2">
                                        <?php echo ucfirst($article['status']); ?>
                                    </span>
                                    <div>
                                        <a href="edit-article.php?id=<?php echo $article['id_artikel']; ?>" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                        <?php if($article['status'] == 'publish'): ?>
                                            <a href="../blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="btn btn-sm btn-outline-info" target="_blank">Lihat</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Menu Guru</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="create-article.php" class="btn btn-outline-primary">
                                <i class="fas fa-edit me-2"></i>Buat Artikel
                            </a>
                            <a href="my-articles.php" class="btn btn-outline-primary">
                                <i class="fas fa-newspaper me-2"></i>Artikel Saya
                            </a>
                            <a href="moderate.php" class="btn btn-outline-primary">
                                <i class="fas fa-tasks me-2"></i>Moderasi Artikel
                            </a>
                            <a href="profile.php" class="btn btn-outline-primary">
                                <i class="fas fa-user me-2"></i>Profil Saya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/dashboard-footer.php'; ?>
