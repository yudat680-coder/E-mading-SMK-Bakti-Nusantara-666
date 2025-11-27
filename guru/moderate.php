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

// Handle publish/reject actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article_id = $_POST['article_id'] ?? '';
    $action = $_POST['action'] ?? '';
    
    if ($article_id && in_array($action, ['publish', 'reject'])) {
        try {
            $pdo->beginTransaction();
            
            if ($action === 'publish') {
                // Update status artikel
                $stmt = $pdo->prepare("UPDATE artikel SET status = 'publish' WHERE id_artikel = ?");
                $stmt->execute([$article_id]);
                
                // Ambil info artikel dan penulis
                $artikel_stmt = $pdo->prepare("SELECT id_user, judul FROM artikel WHERE id_artikel = ?");
                $artikel_stmt->execute([$article_id]);
                $artikel = $artikel_stmt->fetch(PDO::FETCH_ASSOC);
                
                // Buat notifikasi
                $notif_stmt = $pdo->prepare("INSERT INTO notifications (id_user, id_artikel, type, title, message) VALUES (?, ?, ?, ?, ?)");
                $notif_stmt->execute([
                    $artikel['id_user'],
                    $article_id,
                    'article_approved',
                    'Artikel Disetujui',
                    'Artikel Anda "' . $artikel['judul'] . '" telah disetujui dan dipublikasikan.'
                ]);
                
                $success = "Artikel berhasil dipublish dan notifikasi terkirim";
            } else {
                // Ambil info artikel sebelum dihapus
                $artikel_stmt = $pdo->prepare("SELECT id_user, judul FROM artikel WHERE id_artikel = ?");
                $artikel_stmt->execute([$article_id]);
                $artikel = $artikel_stmt->fetch(PDO::FETCH_ASSOC);
                
                // Update status artikel menjadi rejected
                $stmt = $pdo->prepare("UPDATE artikel SET status = 'rejected' WHERE id_artikel = ?");
                $stmt->execute([$article_id]);
                
                // Buat notifikasi
                $notif_stmt = $pdo->prepare("INSERT INTO notifications (id_user, id_artikel, type, title, message) VALUES (?, ?, ?, ?, ?)");
                $notif_stmt->execute([
                    $artikel['id_user'],
                    $article_id,
                    'article_rejected',
                    'Artikel Ditolak',
                    'Artikel Anda "' . $artikel['judul'] . '" ditolak oleh guru.'
                ]);
                
                $success = "Artikel berhasil ditolak dan notifikasi terkirim";
            }
            
            $pdo->commit();
        } catch(PDOException $e) {
            $pdo->rollBack();
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}

// Get pending articles
$pending_articles = $pdo->query("
    SELECT a.*, u.nama, u.avatar, k.nama_kategori 
    FROM artikel a 
    JOIN users u ON a.id_user = u.id_user 
    JOIN kategori k ON a.id_kategori = k.id_kategori 
    WHERE a.status = 'draft' AND u.role = 'siswa'
    ORDER BY a.tanggal DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moderasi Artikel | E-Mading Digital</title>
    <link rel="icon" href="../assets/images/logoikon/baknews.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f8fafc;
            --border-color: #e5e7eb;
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
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: white;
            border-right: 1px solid var(--border-color);
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }
        
        .sidebar-header img {
            max-height: 40px;
        }
        
        .nav-section {
            padding: 1rem 1.5rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--text-light);
            letter-spacing: 0.05em;
        }
        
        .nav-item {
            margin: 0.25rem 1rem;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: var(--text-dark);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s ease;
            font-weight: 500;
        }
        
        .nav-link:hover, .nav-link.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .nav-link i {
            width: 20px;
            margin-right: 0.75rem;
            font-size: 1rem;
        }
        
        .header {
            position: fixed;
            top: 0;
            left: 260px;
            right: 0;
            height: 70px;
            background: white;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 999;
        }
        
        .header-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .main-content {
            margin-left: 260px;
            margin-top: 70px;
            padding: 2rem;
            min-height: calc(100vh - 70px);
        }
        
        .card {
            background: white;
            border-radius: 15px;
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 1.5rem;
            font-weight: 600;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 8px;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.25rem;
            color: var(--text-dark);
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
            <img src="../assets/images/logoikon/baknews.png" alt="E-Mading Digital" class="img-fluid">
        </div>
        <nav class="mt-3">
            <div class="nav-section">Dashboard</div>
            <div class="nav-item">
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-home"></i>Dashboard
                </a>
            </div>
            
            <div class="nav-section">Artikel</div>
            <div class="nav-item">
                <a href="create-article.php" class="nav-link">
                    <i class="fas fa-plus"></i>Buat Artikel
                </a>
            </div>
            <div class="nav-item">
                <a href="my-articles.php" class="nav-link">
                    <i class="fas fa-newspaper"></i>Artikel Saya
                </a>
            </div>
            <div class="nav-item">
                <a href="moderate.php" class="nav-link active">
                    <i class="fas fa-check-circle"></i>Moderasi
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
        <div class="header-title">Moderasi Artikel</div>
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
                <h2 class="mb-1">Moderasi Artikel Siswa</h2>
                <p class="text-muted">Review dan kelola artikel yang dikirim siswa</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <?php if(isset($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?php if(isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Artikel Menunggu Review (<?php echo count($pending_articles); ?>)</h5>
                    </div>
                    <div class="card-body">
                        <?php if(empty($pending_articles)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-check-circle" style="font-size: 4rem; color: #28a745;"></i>
                                <h4 class="mt-3">Semua artikel sudah direview</h4>
                                <p class="text-muted">Tidak ada artikel yang menunggu moderasi saat ini.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach($pending_articles as $article): ?>
                            <div class="card mb-3 border">
                                <div class="card-header">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($article['judul']); ?></h6>
                                            <small class="text-muted d-flex align-items-center gap-2">
                                                <?php if (!empty($article['avatar']) && file_exists('../uploads/'.$article['avatar'])): ?>
                                                    <img src="../uploads/<?php echo htmlspecialchars($article['avatar']); ?>" alt="<?php echo htmlspecialchars($article['nama']); ?>" style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover;">
                                                <?php else: ?>
                                                    <div style="width: 24px; height: 24px; border-radius: 50%; background: var(--primary-color); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 12px;">
                                                        <?php echo strtoupper(substr($article['nama'], 0, 1)); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <span><?php echo htmlspecialchars($article['nama']); ?> | 
                                                <i class="fas fa-tag"></i> <?php echo htmlspecialchars($article['nama_kategori']); ?> | 
                                                <i class="fas fa-calendar"></i> <?php echo date('d/m/Y H:i', strtotime($article['tanggal'])); ?></span>
                                            </small>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="article_id" value="<?php echo $article['id_artikel']; ?>">
                                                <button type="submit" name="action" value="publish" class="btn btn-sm btn-success" 
                                                        onclick="return confirm('Publish artikel ini?')">
                                                    <i class="fas fa-check"></i> Publish
                                                </button>
                                                <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger" 
                                                        onclick="return confirm('Tolak artikel ini? Artikel akan dihapus.')">
                                                    <i class="fas fa-times"></i> Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                    <div class="card-body">
                                        <?php if($article['gambar']): ?>
                                        <div class="mb-3">
                                            <img src="../<?php echo $article['gambar']; ?>" alt="Foto artikel" 
                                                 class="img-fluid rounded" style="max-height: 200px;">
                                        </div>
                                        <?php endif; ?>
                                        
                                        <div class="article-content">
                                            <?php 
                                            $content = htmlspecialchars($article['konten']);
                                            echo nl2br(strlen($content) > 500 ? substr($content, 0, 500) . '...' : $content);
                                            ?>
                                        </div>
                                        
                                        <?php if(strlen($article['konten']) > 500): ?>
                                        <button class="btn btn-sm btn-outline-primary mt-2" 
                                                onclick="toggleContent(<?php echo $article['id_artikel']; ?>)">
                                            <i class="fas fa-eye"></i> Baca Selengkapnya
                                        </button>
                                        <div id="full-content-<?php echo $article['id_artikel']; ?>" style="display: none;">
                                            <hr>
                                            <?php echo nl2br(htmlspecialchars($article['konten'])); ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function toggleContent(articleId) {
        var fullContent = document.getElementById('full-content-' + articleId);
        if (fullContent.style.display === 'none') {
            fullContent.style.display = 'block';
        } else {
            fullContent.style.display = 'none';
        }
    }
    </script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('show');
        }
    </script>
</body>
</html>
