<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Get user profile for header
$user_stmt = $pdo->prepare("SELECT nama, avatar FROM users WHERE id_user = ?");
$user_stmt->execute([$_SESSION['user_id']]);
$user = $user_stmt->fetch();

// Get filter parameters
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$kategori = $_GET['kategori'] ?? '';

// Build query
$where_conditions = ["a.status = 'publish'"];
$params = [];

if ($start_date) {
    $where_conditions[] = "DATE(a.tanggal) >= ?";
    $params[] = $start_date;
}

if ($end_date) {
    $where_conditions[] = "DATE(a.tanggal) <= ?";
    $params[] = $end_date;
}

if ($kategori) {
    $where_conditions[] = "a.id_kategori = ?";
    $params[] = $kategori;
}

$where_clause = implode(' AND ', $where_conditions);

// Get published articles
$query = "
    SELECT a.id_artikel, a.judul, a.tanggal, a.views,
           u.nama as penulis, k.nama_kategori,
           (SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel) as total_likes,
           (SELECT COUNT(*) FROM komentar c WHERE c.id_artikel = a.id_artikel) as total_komentar
    FROM artikel a 
    JOIN users u ON a.id_user = u.id_user 
    JOIN kategori k ON a.id_kategori = k.id_kategori 
    WHERE $where_clause
    ORDER BY a.tanggal DESC
";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$articles = $stmt->fetchAll();

// Get categories for filter
$categories = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();

// Statistics
$total_articles = count($articles);
$total_views = array_sum(array_column($articles, 'views'));
$total_likes = array_sum(array_column($articles, 'total_likes'));
$total_comments = array_sum(array_column($articles, 'total_komentar'));

// Artikel Terpopuler (Top 5)
$popular_query = "SELECT a.judul, a.views, u.nama as penulis, k.nama_kategori,
    (SELECT COUNT(*) FROM likes WHERE id_artikel=a.id_artikel) as likes
    FROM artikel a
    JOIN users u ON a.id_user = u.id_user
    JOIN kategori k ON a.id_kategori = k.id_kategori
    WHERE a.status='publish'
    ORDER BY a.views DESC LIMIT 5";
$popular = $pdo->query($popular_query)->fetchAll();

// Statistik per Kategori
$per_kategori_query = "SELECT k.nama_kategori, COUNT(a.id_artikel) as total,
    COALESCE(SUM(a.views), 0) as total_views
    FROM kategori k
    LEFT JOIN artikel a ON k.id_kategori = a.id_kategori AND a.status='publish'
    GROUP BY k.id_kategori
    ORDER BY total DESC";
$per_kategori = $pdo->query($per_kategori_query)->fetchAll();

// Top Penulis (Top 5)
$top_penulis_query = "SELECT u.nama, COUNT(a.id_artikel) as total_artikel,
    COALESCE(SUM(a.views), 0) as total_views
    FROM users u
    LEFT JOIN artikel a ON u.id_user = a.id_user AND a.status='publish'
    GROUP BY u.id_user
    HAVING total_artikel > 0
    ORDER BY total_artikel DESC LIMIT 5";
$top_penulis = $pdo->query($top_penulis_query)->fetchAll();

// Trend 6 Bulan Terakhir
$monthly_query = "SELECT DATE_FORMAT(tanggal, '%Y-%m') as bulan, COUNT(*) as total
    FROM artikel
    WHERE status='publish' AND tanggal >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY bulan
    ORDER BY bulan";
$monthly = $pdo->query($monthly_query)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Admin | E-Mading</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f8fafc;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }
        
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
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 25px rgba(0,0,0,0.08); }
        .table th { border: none; font-weight: 600; color: var(--text-dark); }
        .btn-primary { background: var(--primary-color); border: none; border-radius: 8px; }
        
        .mobile-toggle { display: none; background: none; border: none; font-size: 1.25rem; color: var(--text-dark); }
        
        @media print {
            .no-print { display: none !important; }
            .sidebar { display: none !important; }
            .header { display: none !important; }
            .main-content { margin-left: 0 !important; padding: 20px !important; }
            body { background: white !important; }
            .card { border: 1px solid #ddd !important; box-shadow: none !important; }
            .table { font-size: 12px; }
            .badge { border: 1px solid #ddd; }
            h3 { margin-top: 0; }
            @page { margin: 1cm; }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .header {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .mobile-toggle {
                display: block;
            }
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
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-home"></i>Dashboard
                </a>
            </div>
            
            <div class="nav-section">Manajemen</div>
            <div class="nav-item">
                <a href="users.php" class="nav-link">
                    <i class="fas fa-users"></i>Kelola Users
                </a>
            </div>
            <div class="nav-item">
                <a href="articles.php" class="nav-link">
                    <i class="fas fa-newspaper"></i>Kelola Artikel
                </a>
            </div>
            <div class="nav-item">
                <a href="categories.php" class="nav-link">
                    <i class="fas fa-tags"></i>Kelola Kategori
                </a>
            </div>
            <div class="nav-item">
                <a href="reports.php" class="nav-link active">
                    <i class="fas fa-chart-bar"></i>Laporan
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
        <div class="header-title">Laporan</div>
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
            <div class="row">
                <div class="col-xl-12">
                    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
                        <h2>Laporan Artikel Terpublikasi</h2>
                        <div>
                            <button onclick="window.print()" class="btn btn-primary">
                                <i class="fas fa-print"></i> Cetak Laporan
                            </button>
                            <button onclick="exportPDF()" class="btn btn-success ms-2" id="exportPdfBtn">
                                <i class="fas fa-download"></i> Export PDF
                            </button>
                            <button onclick="exportPDFAlternative()" class="btn btn-warning ms-2" title="Alternatif jika export PDF gagal">
                                <i class="fas fa-download"></i> Print to PDF
                            </button>
                        </div>
                    </div>

                    <!-- Filter Form -->
                    <div class="card mb-4 no-print">
                        <div class="card-header">
                            <h5>Filter Laporan</h5>
                        </div>
                        <div class="card-body">
                            <form method="GET" class="row">
                                <div class="col-md-3">
                                    <label class="form-label">Tanggal Mulai</label>
                                    <input type="date" name="start_date" class="form-control" 
                                           value="<?php echo $start_date; ?>">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Tanggal Akhir</label>
                                    <input type="date" name="end_date" class="form-control" 
                                           value="<?php echo $end_date; ?>">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Kategori</label>
                                    <select name="kategori" class="form-select">
                                        <option value="">Semua Kategori</option>
                                        <?php foreach($categories as $cat): ?>
                                        <option value="<?php echo $cat['id_kategori']; ?>" 
                                                <?php echo ($kategori == $cat['id_kategori']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat['nama_kategori']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">&nbsp;</label>
                                    <button type="submit" class="btn btn-success form-control">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Report Header -->
                    <div class="text-center mb-4">
                        <h3>LAPORAN ARTIKEL E-MADING DIGITAL</h3>
                        <p>Periode: <?php echo date('d/m/Y', strtotime($start_date)); ?> - <?php echo date('d/m/Y', strtotime($end_date)); ?></p>
                        <p>Tanggal Cetak: <?php echo date('d/m/Y H:i'); ?></p>
                    </div>

                    <!-- Statistics -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6">
                            <div class="card dashnum-card dashnum-card-small overflow-hidden">
                                <span class="round bg-primary small"></span>
                                <span class="round bg-primary big"></span>
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avtar avtar-lg bg-light-primary">
                                            <i class="text-primary fas fa-file-text"></i>
                                        </div>
                                        <div class="ms-2">
                                            <h4 class="mb-1"><?php echo $total_articles; ?></h4>
                                            <p class="mb-0 opacity-75 text-sm">Total Artikel</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card dashnum-card dashnum-card-small overflow-hidden">
                                <span class="round bg-success small"></span>
                                <span class="round bg-success big"></span>
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avtar avtar-lg bg-light-success">
                                            <i class="text-success fas fa-eye"></i>
                                        </div>
                                        <div class="ms-2">
                                            <h4 class="mb-1"><?php echo number_format($total_views); ?></h4>
                                            <p class="mb-0 opacity-75 text-sm">Total Views</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card dashnum-card dashnum-card-small overflow-hidden">
                                <span class="round bg-info small"></span>
                                <span class="round bg-info big"></span>
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avtar avtar-lg bg-light-info">
                                            <i class="text-info fas fa-heart"></i>
                                        </div>
                                        <div class="ms-2">
                                            <h4 class="mb-1"><?php echo $total_likes; ?></h4>
                                            <p class="mb-0 opacity-75 text-sm">Total Likes</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card dashnum-card dashnum-card-small overflow-hidden">
                                <span class="round bg-warning small"></span>
                                <span class="round bg-warning big"></span>
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avtar avtar-lg bg-light-warning">
                                            <i class="text-warning fas fa-comment"></i>
                                        </div>
                                        <div class="ms-2">
                                            <h4 class="mb-1"><?php echo $total_comments; ?></h4>
                                            <p class="mb-0 opacity-75 text-sm">Total Komentar</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Grafik Trend -->
                    <div class="card mb-4 no-print">
                        <div class="card-header">
                            <h5>📈 Trend Publikasi Artikel (6 Bulan Terakhir)</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="trendChart" height="80"></canvas>
                        </div>
                    </div>

                    <!-- Grafik Kategori & Penulis -->
                    <div class="row mb-4 no-print">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>📊 Artikel per Kategori</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="kategoriChart"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>✍️ Top 5 Penulis</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="penulisChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Artikel Terpopuler -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>🔥 Artikel Terpopuler</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Judul</th>
                                            <th>Penulis</th>
                                            <th>Kategori</th>
                                            <th>Views</th>
                                            <th>Likes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($popular as $art): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($art['judul']) ?></td>
                                            <td><?= htmlspecialchars($art['penulis']) ?></td>
                                            <td><span class="badge bg-dark text-white"><?= htmlspecialchars($art['nama_kategori']) ?></span></td>
                                            <td><span class="badge bg-dark text-white"><?= number_format($art['views']) ?></span></td>
                                            <td><span class="badge bg-dark text-white"><?= $art['likes'] ?></span></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Statistik per Kategori -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>📂 Statistik per Kategori</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Kategori</th>
                                            <th>Total Artikel</th>
                                            <th>Total Views</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($per_kategori as $kat): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($kat['nama_kategori']) ?></td>
                                            <td><span class="badge bg-dark text-white"><?= $kat['total'] ?></span></td>
                                            <td><span class="badge bg-dark text-white"><?= number_format($kat['total_views']) ?></span></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Top Penulis -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>🏆 Penulis Teraktif</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Penulis</th>
                                            <th>Total Artikel</th>
                                            <th>Total Views</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($top_penulis as $penulis): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($penulis['nama']) ?></td>
                                            <td><span class="badge bg-dark text-white"><?= $penulis['total_artikel'] ?></span></td>
                                            <td><span class="badge bg-dark text-white"><?= number_format($penulis['total_views']) ?></span></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Articles Table -->
                    <div class="card table-card">
                        <div class="card-header">
                            <h5>Daftar Artikel Terpublikasi</h5>
                        </div>
                        <div class="card-body p-0">
                            <?php if(empty($articles)): ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-file-text f-40 text-muted mb-3 d-block"></i>
                                    <p class="text-muted">Tidak ada artikel yang ditemukan untuk periode ini.</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Judul</th>
                                                <th>Penulis</th>
                                                <th>Kategori</th>
                                                <th>Tanggal</th>
                                                <th>Views</th>
                                                <th>Likes</th>
                                                <th>Komentar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($articles as $index => $article): ?>
                                            <tr>
                                                <td><?php echo $index + 1; ?></td>
                                                <td>
                                                    <h6 class="mb-1"><?php echo htmlspecialchars($article['judul']); ?></h6>
                                                </td>
                                                <td><?php echo htmlspecialchars($article['penulis']); ?></td>
                                                <td>
                                                    <span class="badge bg-dark text-white"><?php echo htmlspecialchars($article['nama_kategori']); ?></span>
                                                </td>
                                                <td><?php echo date('d/m/Y', strtotime($article['tanggal'])); ?></td>
                                                <td><span class="badge bg-dark text-white"><?php echo number_format($article['views']); ?></span></td>
                                                <td><span class="badge bg-dark text-white"><?php echo $article['total_likes']; ?></span></td>
                                                <td><span class="badge bg-dark text-white"><?php echo $article['total_komentar']; ?></span></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr class="table-active">
                                                <th colspan="5">TOTAL</th>
                                                <th><span class="badge bg-info"><?php echo number_format($total_views); ?></span></th>
                                                <th><span class="badge bg-success"><?php echo $total_likes; ?></span></th>
                                                <th><span class="badge bg-warning"><?php echo $total_comments; ?></span></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Report Footer -->
                    <div class="mt-4 text-end">
                        <p class="text-muted">Laporan ini digenerate secara otomatis oleh sistem E-Mading Digital</p>
                        <p class="text-muted">Administrator: <?php echo $_SESSION['user_name']; ?></p>
                    </div>
                </div>
            </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <!-- Fallback jika CDN gagal -->
    <script>
        if (typeof html2pdf === 'undefined') {
            console.warn('html2pdf CDN failed, loading fallback...');
            const script = document.createElement('script');
            script.src = 'https://unpkg.com/html2pdf.js@0.10.1/dist/html2pdf.bundle.min.js';
            document.head.appendChild(script);
        }
    </script>
    <script>
        function exportPDF() {
  
            // Hide no-print elements
            const noPrintElements = document.querySelectorAll('.no-print');
            noPrintElements.forEach(el => el.style.display = 'none');
            
            const element = document.querySelector('.main-content');
            const opt = {
                margin: [10, 10, 10, 10],
                filename: 'Laporan_Artikel_<?php echo date("Y-m-d"); ?>.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { 
                    scale: 1.5,
                    useCORS: true,
                    allowTaint: true,
                    logging: false
                },
                jsPDF: { 
                    unit: 'mm', 
                    format: 'a4', 
                    orientation: 'portrait'
                },
                pagebreak: { mode: ['avoid-all', 'css', 'legacy'] }
            };
            
            html2pdf().set(opt).from(element).save().then(() => {
                // Show no-print elements back
                noPrintElements.forEach(el => el.style.display = '');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-download"></i> Export PDF';
            }).catch(error => {
                console.error('PDF generation failed:', error);
                alert('Gagal membuat PDF. Gunakan tombol "Print to PDF" sebagai alternatif.');
                // Show no-print elements back on error
                noPrintElements.forEach(el => el.style.display = '');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-download"></i> Export PDF';
            });
        }
        
        function exportPDFAlternative() {
            // Hide no-print elements
            const noPrintElements = document.querySelectorAll('.no-print');
            noPrintElements.forEach(el => el.style.display = 'none');
            
            // Open print dialog with PDF-friendly styling
            const originalTitle = document.title;
            document.title = 'Laporan_Artikel_<?php echo date("Y-m-d"); ?>';
            
            setTimeout(() => {
                window.print();
                // Restore after print
                setTimeout(() => {
                    noPrintElements.forEach(el => el.style.display = '');
                    document.title = originalTitle;
                }, 1000);
            }, 500);
        }
    </script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('show');
        }
    </script>
    <script>
        // Trend Chart
        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels: <?= json_encode(array_column($monthly, 'bulan')) ?>,
                datasets: [{
                    label: 'Artikel Dipublikasi',
                    data: <?= json_encode(array_column($monthly, 'total')) ?>,
                    borderColor: '#4680ff',
                    backgroundColor: 'rgba(70, 128, 255, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: true }
                }
            }
        });

        // Kategori Chart
        new Chart(document.getElementById('kategoriChart'), {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_column($per_kategori, 'nama_kategori')) ?>,
                datasets: [{
                    data: <?= json_encode(array_column($per_kategori, 'total')) ?>,
                    backgroundColor: ['#4680ff', '#2ca87f', '#ff9800', '#dc2626', '#9333ea']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true
            }
        });

        // Penulis Chart
        new Chart(document.getElementById('penulisChart'), {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($top_penulis, 'nama')) ?>,
                datasets: [{
                    label: 'Artikel',
                    data: <?= json_encode(array_column($top_penulis, 'total_artikel')) ?>,
                    backgroundColor: '#2ca87f'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    </script>
</body>
</html>
