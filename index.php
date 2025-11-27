<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

try {
    require_once 'config/database.php';
    $featured_articles = $pdo->query("SELECT a.*, u.nama as penulis, u.avatar as penulis_avatar, k.nama_kategori, (SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel) as like_count, (SELECT COUNT(*) FROM komentar km WHERE km.id_artikel = a.id_artikel) as comment_count FROM artikel a JOIN users u ON a.id_user = u.id_user JOIN kategori k ON a.id_kategori = k.id_kategori WHERE a.status = 'publish' ORDER BY a.tanggal DESC LIMIT 6")->fetchAll();
    $stats = $pdo->query("SELECT COUNT(*) as total_articles, COUNT(CASE WHEN MONTH(tanggal) = MONTH(CURRENT_DATE()) THEN 1 END) as monthly_articles, COUNT(DISTINCT id_user) as active_writers, (SELECT COUNT(*) FROM kategori) as total_categories FROM artikel WHERE status = 'publish'")->fetch();
} catch(Exception $e) {
    $featured_articles = [];
    $stats = ['total_articles' => 0, 'active_writers' => 0];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Mading Digital - Portal Berita Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --accent-color: #3b82f6;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f8fafc;
            --border-color: #e5e7eb;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; line-height: 1.6; color: var(--text-dark); }
        
        /* Header */
        .navbar { background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); padding: 1rem 0; box-shadow: 0 2px 20px rgba(37, 99, 235, 0.1); }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; color: white !important; }
        .navbar-nav .nav-link { color: rgba(255,255,255,0.9) !important; font-weight: 500; margin: 0 0.5rem; transition: all 0.3s; }
        .navbar-nav .nav-link:hover { color: white !important; transform: translateY(-1px); }
        .btn-outline-light { border: 2px solid rgba(255,255,255,0.3); color: white; font-weight: 500; }
        .btn-outline-light:hover { background: white; color: var(--primary-color); }
        
        /* Hero Section */
        .hero { background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); padding: 4rem 0; color: white; position: relative; overflow: hidden; }
        .hero::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>'); }
        .hero-content { position: relative; z-index: 2; }
        .hero h1 { font-size: 3.5rem; font-weight: 700; margin-bottom: 1.5rem; }
        .hero p { font-size: 1.25rem; margin-bottom: 2rem; opacity: 0.9; }
        .hero-stats { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 15px; padding: 2rem; margin-top: 3rem; }
        .stat-item { text-align: center; }
        .stat-number { font-size: 2.5rem; font-weight: 700; display: block; }
        .stat-label { font-size: 0.9rem; opacity: 0.8; }
        
        /* Search Bar */
        .search-section { background: var(--bg-light); padding: 2rem 0; }
        .search-bar { max-width: 600px; margin: 0 auto; position: relative; }
        .search-bar input { border-radius: 50px; padding: 1rem 1.5rem; border: 2px solid var(--border-color); font-size: 1.1rem; }
        .search-bar button { position: absolute; right: 5px; top: 5px; bottom: 5px; border-radius: 50px; padding: 0 2rem; }
        
        /* Featured Articles */
        .featured-section { padding: 4rem 0; }
        .section-title { font-size: 2.5rem; font-weight: 700; text-align: center; margin-bottom: 3rem; color: var(--text-dark); }
        .article-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 25px rgba(0,0,0,0.08); transition: all 0.3s; height: 100%; }
        .article-card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.15); }
        .article-image { height: 200px; background-size: cover; background-position: center; position: relative; }
        .article-category { position: absolute; top: 1rem; left: 1rem; background: var(--primary-color); color: white; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500; }
        .article-content { padding: 1.5rem; }
        .article-title { font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-dark); }
        .article-meta { color: var(--text-light); font-size: 0.9rem; margin-bottom: 1rem; }
        .article-stats { display: flex; gap: 1rem; color: var(--text-light); font-size: 0.9rem; }
        
        /* Categories */
        .categories-section { background: var(--bg-light); padding: 4rem 0; }
        .category-card { background: white; border-radius: 15px; padding: 2rem; text-align: center; transition: all 0.3s; height: 100%; }
        .category-card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.1); }
        .category-icon { font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem; }
        .category-title { font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem; }
        .category-desc { color: var(--text-light); font-size: 0.9rem; }
        
        /* Footer */
        .footer { background: linear-gradient(135deg, var(--text-dark) 0%, #111827 100%); color: white; padding: 3rem 0 1rem; }
        .footer h5 { font-weight: 600; margin-bottom: 1rem; }
        .footer a { color: rgba(255,255,255,0.7); text-decoration: none; transition: color 0.3s; }
        .footer a:hover { color: white; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); margin-top: 2rem; padding-top: 1rem; text-align: center; color: rgba(255,255,255,0.7); }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.5rem; }
            .hero p { font-size: 1.1rem; }
            .section-title { font-size: 2rem; }
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                E-Mading Digital
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="prestasi.php">Prestasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="kegiatan.php">Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link" href="opini.php">Opini</a></li>
                    <li class="nav-item"><a class="nav-link" href="informasi.php">Informasi</a></li>
                </ul>
                
                <div class="d-flex gap-2">
                    <?php if(isset($_SESSION['user_id']) && isset($_SESSION['user_role'])): ?>
                        <a href="<?php echo htmlspecialchars($_SESSION['user_role']); ?>/dashboard.php" class="btn btn-outline-light">Dashboard</a>
                        <a href="logout.php" class="btn btn-light">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light">Login</a>
                        <a href="register.php" class="btn btn-light">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content">
                        <h1>E-Mading Digital</h1>
                        <p>Platform digital untuk berbagi informasi, prestasi, dan karya siswa. Mari bersama membangun komunitas sekolah yang lebih informatif dan kreatif.</p>
                        <div class="d-flex gap-3">
                            <a href="#articles" class="btn btn-light btn-lg">Baca Artikel</a>
                            <?php if(!isset($_SESSION['user_id'])): ?>
                            <a href="register.php" class="btn btn-outline-light btn-lg">Bergabung Sekarang</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="hero-stats">
                        <div class="row">
                            <div class="col-6">
                                <div class="stat-item">
                                    <span class="stat-number"><?php echo $stats['total_articles'] ?? 0; ?></span>
                                    <span class="stat-label">Total Artikel</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-item">
                                    <span class="stat-number"><?php echo $stats['active_writers'] ?? 0; ?></span>
                                    <span class="stat-label">Penulis Aktif</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="search-section">
        <div class="container">
            <div class="search-bar">
                <form action="search.php" method="GET" class="position-relative">
                    <input type="text" name="q" class="form-control" placeholder="Cari artikel, berita, atau informasi...">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Featured Articles -->
    <section class="featured-section" id="articles">
        <div class="container">
            <h2 class="section-title">Artikel Terbaru</h2>
            
            <div class="row g-4">
                <?php if(!empty($featured_articles)): ?>
                    <?php foreach($featured_articles as $article): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="article-card">
                            <div class="article-image" style="background-image: url('<?php echo !empty($article['gambar']) ? (strpos($article['gambar'], 'uploads/') === 0 ? $article['gambar'] : 'uploads/'.$article['gambar']) : 'https://via.placeholder.com/400x200?text=No+Image'; ?>');">
                                <span class="article-category"><?php echo htmlspecialchars($article['nama_kategori']); ?></span>
                            </div>
                            <div class="article-content">
                                <h3 class="article-title">
                                    <a href="blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="text-decoration-none text-dark">
                                        <?php echo htmlspecialchars($article['judul']); ?>
                                    </a>
                                </h3>
                                <div class="article-meta">
                                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($article['penulis']); ?>
                                    <span class="mx-2">•</span>
                                    <i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($article['tanggal'])); ?>
                                </div>
                                <div class="article-stats">
                                    <span><i class="fas fa-heart"></i> <?php echo $article['like_count']; ?></span>
                                    <span><i class="fas fa-comment"></i> <?php echo $article['comment_count']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="text-muted">Belum ada artikel yang dipublikasikan.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-5">
                <a href="blog-list-01.php" class="btn btn-primary btn-lg">Lihat Semua Artikel</a>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="categories-section">
        <div class="container">
            <h2 class="section-title">Kategori Artikel</h2>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h4 class="category-title">Prestasi</h4>
                        <p class="category-desc">Berbagai pencapaian dan prestasi siswa di bidang akademik maupun non-akademik</p>
                        <a href="prestasi.php" class="btn btn-outline-primary">Lihat Prestasi</a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h4 class="category-title">Kegiatan</h4>
                        <p class="category-desc">Dokumentasi berbagai kegiatan sekolah, ekstrakurikuler, dan acara khusus</p>
                        <a href="kegiatan.php" class="btn btn-outline-primary">Lihat Kegiatan</a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-edit"></i>
                        </div>
                        <h4 class="category-title">Opini</h4>
                        <p class="category-desc">Pemikiran, pandangan, dan opini dari siswa tentang berbagai topik</p>
                        <a href="opini.php" class="btn btn-outline-primary">Baca Opini</a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <h4 class="category-title">Informasi</h4>
                        <p class="category-desc">Informasi penting seputar sekolah, pengumuman, dan berita terkini</p>
                        <a href="informasi.php" class="btn btn-outline-primary">Lihat Info</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <h5>E-Mading Digital</h5>
                    <p>Platform digital untuk berbagi informasi, prestasi, dan karya siswa. Mari bersama membangun komunitas sekolah yang lebih informatif dan kreatif.</p>
                </div>
                
                <div class="col-lg-2">
                    <h5>Menu</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="about.php">Tentang</a></li>
                        <li><a href="contact.php">Kontak</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3">
                    <h5>Kategori</h5>
                    <ul class="list-unstyled">
                        <li><a href="prestasi.php">Prestasi</a></li>
                        <li><a href="kegiatan.php">Kegiatan</a></li>
                        <li><a href="opini.php">Opini</a></li>
                        <li><a href="informasi.php">Informasi</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3">
                    <h5>Akun</h5>
                    <ul class="list-unstyled">
                        <?php if(isset($_SESSION['user_id']) && isset($_SESSION['user_role'])): ?>
                            <li><a href="<?php echo htmlspecialchars($_SESSION['user_role']); ?>/dashboard.php">Dashboard</a></li>
                            <li><a href="logout.php">Logout</a></li>
                        <?php else: ?>
                            <li><a href="login.php">Login</a></li>
                            <li><a href="register.php">Daftar</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> E-Mading Digital. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>