<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'siswa') {
    header('Location: ../login.php');
    exit;
}

// Get user profile
$user_stmt = $pdo->prepare("SELECT nama, avatar FROM users WHERE id_user = ?");
$user_stmt->execute([$_SESSION['user_id']]);
$user = $user_stmt->fetch();

// Get student's articles with like and comment counts
$my_articles = $pdo->prepare("
    SELECT a.*, k.nama_kategori,
    (SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel) as like_count,
    (SELECT COUNT(*) FROM komentar km WHERE km.id_artikel = a.id_artikel) as comment_count
    FROM artikel a 
    JOIN kategori k ON a.id_kategori = k.id_kategori 
    WHERE a.id_user = ? 
    ORDER BY a.tanggal DESC
");
$my_articles->execute([$_SESSION['user_id']]);
$articles = $my_articles->fetchAll();

$stats = [];
$stats['total_articles'] = count($articles);
$stats['published'] = count(array_filter($articles, function($a) { return $a['status'] == 'publish'; }));
$stats['draft'] = count(array_filter($articles, function($a) { return $a['status'] == 'draft'; }));
$stats['total_likes'] = array_sum(array_column($articles, 'like_count'));
$stats['total_comments'] = array_sum(array_column($articles, 'comment_count'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - E-Mading Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f8fafc;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-light); }
        
        .sidebar { width: 260px; height: 100vh; background: white; position: fixed; left: 0; top: 0; z-index: 1000; box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
        .sidebar-header { padding: 1.5rem; border-bottom: 1px solid #e5e7eb; }
        .sidebar-brand { font-weight: 700; font-size: 1.2rem; color: var(--primary-color); text-decoration: none; }
        .sidebar-nav { padding: 1rem 0; }
        .nav-item { margin: 0.25rem 1rem; }
        .nav-link { display: flex; align-items: center; padding: 0.75rem 1rem; color: var(--text-dark); text-decoration: none; border-radius: 8px; transition: all 0.3s; }
        .nav-link:hover, .nav-link.active { background: var(--primary-color); color: white; }
        .nav-link i { width: 20px; margin-right: 0.75rem; }
        .nav-section { padding: 0.5rem 1rem; font-size: 0.75rem; font-weight: 600; color: var(--text-light); text-transform: uppercase; }
        
        .header { height: 70px; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: fixed; top: 0; left: 260px; right: 0; z-index: 999; display: flex; align-items: center; justify-content: space-between; padding: 0 2rem; }
        .header-title { font-weight: 600; color: var(--text-dark); }
        
        .main-content { margin-left: 260px; margin-top: 70px; padding: 2rem; }
        .stats-card { background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 5px 25px rgba(0,0,0,0.08); transition: all 0.3s; height: 100%; }
        .stats-card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.15); }
        .stats-icon { width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .stats-number { font-size: 2.5rem; font-weight: 700; color: var(--text-dark); }
        .stats-label { color: var(--text-light); font-size: 0.9rem; }
        
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 25px rgba(0,0,0,0.08); }
        .table th { border: none; font-weight: 600; color: var(--text-dark); }
        .btn-primary { background: var(--primary-color); border: none; border-radius: 8px; }
        
        .action-card { background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; border-radius: 15px; padding: 2rem; margin-bottom: 2rem; }
        .action-card h3 { font-weight: 700; margin-bottom: 1rem; }
        .action-card p { opacity: 0.9; margin-bottom: 1.5rem; }
        .btn-light { border-radius: 8px; font-weight: 500; }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s; }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .header { left: 0; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="dashboard.php" class="sidebar-brand d-flex align-items-center">
                E-Mading Digital
            </a>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">Dashboard</div>
            <div class="nav-item">
                <a href="dashboard.php" class="nav-link active">
                    <i class="fas fa-tachometer-alt"></i>Dashboard
                </a>
            </div>
            
            <div class="nav-section">Artikel</div>
            <div class="nav-item">
                <a href="create-article.php" class="nav-link">
                    <i class="fas fa-edit"></i>Buat Artikel
                </a>
            </div>
            <div class="nav-item">
                <a href="my-articles.php" class="nav-link">
                    <i class="fas fa-newspaper"></i>Artikel Saya
                </a>
            </div>
            
            <div class="nav-section">Akun</div>
            <div class="nav-item">
                <a href="profile.php" class="nav-link">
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
    
    <div class="header">
        <button class="mobile-toggle d-md-none" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <div class="header-title">Dashboard Siswa</div>
        <div class="dropdown">
            <a class="d-flex align-items-center text-decoration-none" href="#" role="button" data-bs-toggle="dropdown">
                <?php if (!empty($user['avatar']) && file_exists('../uploads/'.$user['avatar'])): ?>
                    <img src="../uploads/<?php echo htmlspecialchars($user['avatar']); ?>" alt="Avatar" width="32" height="32" class="rounded-circle me-2">
                <?php else: ?>
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white me-2" style="width: 32px; height: 32px; font-size: 14px;">
                        <?php echo strtoupper(substr($user['nama'], 0, 1)); ?>
                    </div>
                <?php endif; ?>
                <span class="text-dark"><?php echo htmlspecialchars($user['nama']); ?></span>
                <i class="fas fa-chevron-down ms-2 text-muted"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i>Profil</a></li>
                <li><a class="dropdown-item" href="../index.php"><i class="fas fa-home me-2"></i>Website</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="row mb-4">
            <div class="col">
                <h2 class="mb-1">Selamat Datang, <?php echo htmlspecialchars($user['nama']); ?></h2>
                <p class="text-muted">Panel siswa E-Mading Digital</p>
            </div>
        </div>
            
            <div class="row g-4 mb-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-primary bg-opacity-10 text-primary me-3">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <div>
                                <div class="stats-number"><?php echo $stats['total_articles']; ?></div>
                                <div class="stats-label">Total Artikel</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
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
                
                <div class="col-lg-3 col-md-6">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-warning bg-opacity-10 text-warning me-3">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <div class="stats-number"><?php echo $stats['draft']; ?></div>
                                <div class="stats-label">Menunggu Review</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-danger bg-opacity-10 text-danger me-3">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div>
                                <div class="stats-number"><?php echo $stats['total_likes']; ?></div>
                                <div class="stats-label">Total Likes</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Create Article Widget -->
            <div class="row g-4 mb-4">
                <div class="col-12">
                    <div class="action-card">
                        <h3><i class="fas fa-pencil-alt me-2"></i>Mulai Menulis</h3>
                        <p>Tulis artikel tentang pengalaman, prestasi, atau hal menarik lainnya untuk dibagikan kepada komunitas sekolah</p>
                        <a href="create-article.php" class="btn btn-light">
                            <i class="fas fa-pencil-alt me-2"></i>Buat Artikel Baru
                        </a>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Artikel Terbaru Saya</h5>
                            <a href="my-articles.php" class="btn btn-primary btn-sm">Lihat Semua</a>
                        </div>
                        <div class="card-body">
                            <?php if(empty($articles)): ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-newspaper" style="font-size: 4rem; opacity: 0.3;"></i>
                                    <h5 class="mt-3">Belum Ada Artikel</h5>
                                    <p class="text-muted">Mulai menulis artikel pertama Anda</p>
                                    <a href="create-article.php" class="btn btn-primary">
                                        <i class="fas fa-pencil-alt me-2"></i>Buat Artikel
                                    </a>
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
                                        <div class="mt-1">
                                            <span class="badge bg-danger bg-opacity-10 text-danger me-1">
                                                <i class="fas fa-heart"></i> <?php echo $article['like_count']; ?>
                                            </span>
                                            <span class="badge bg-info bg-opacity-10 text-info">
                                                <i class="fas fa-comment"></i> <?php echo $article['comment_count']; ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge <?php echo $article['status'] == 'publish' ? 'bg-success' : 'bg-warning'; ?> mb-2">
                                            <?php echo $article['status'] == 'publish' ? 'Published' : 'Menunggu Review'; ?>
                                        </span>
                                        <div>
                                            <?php if($article['status'] == 'publish'): ?>
                                                <a href="../blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                <?php if(count($articles) > 5): ?>
                                    <div class="text-center mt-3">
                                        <a href="my-articles.php" class="btn btn-outline-primary">
                                            Lihat Semua Artikel <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Statistik Interaksi</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="text-center">
                                        <div class="stats-number text-danger"><?php echo $stats['total_likes']; ?></div>
                                        <div class="stats-label"><i class="fas fa-heart text-danger"></i> Total Likes</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center">
                                        <div class="stats-number text-info"><?php echo $stats['total_comments']; ?></div>
                                        <div class="stats-label"><i class="fas fa-comment text-info"></i> Komentar</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    

                </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('show');
        }
    </script>
</body>
</html>
