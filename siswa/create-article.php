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
$user_data = $user_stmt->fetch();

// Get categories
$categories = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $id_kategori = $_POST['id_kategori'] ?? '';
    $gambar = '';
    
    if (empty($judul) || empty($isi) || empty($id_kategori)) {
        $error = "Semua field harus diisi";
    } else {
        // Handle file upload
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
            $upload_dir = '../uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array(strtolower($file_extension), $allowed)) {
                $gambar = 'article_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
                
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $gambar)) {
                    $gambar = 'uploads/' . $gambar;
                } else {
                    $gambar = '';
                }
            }
        }
        
        try {
            $stmt = $pdo->prepare("INSERT INTO artikel (judul, konten, id_user, id_kategori, gambar, status) VALUES (?, ?, ?, ?, ?, 'draft')");
            $stmt->execute([$judul, $isi, $_SESSION['user_id'], $id_kategori, $gambar]);
            
            // Log aktivitas
            $log_stmt = $pdo->prepare("INSERT INTO log_aktivitas (id_user, aksi) VALUES (?, 'Membuat artikel baru')");
            $log_stmt->execute([$_SESSION['user_id']]);
            
            header('Location: dashboard.php?success=Artikel berhasil dibuat dan menunggu review');
            exit;
        } catch(PDOException $e) {
            $error = "Terjadi kesalahan saat menyimpan artikel";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Artikel | E-Mading</title>

    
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
            
            <div class="nav-section">Artikel</div>
            <div class="nav-item">
                <a href="create-article.php" class="nav-link active">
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
        <div class="header-title">Buat Artikel</div>
        <div class="dropdown">
            <a class="d-flex align-items-center text-decoration-none" href="#" role="button" data-bs-toggle="dropdown">
                <?php if (!empty($user_data['avatar']) && file_exists('../uploads/'.$user_data['avatar'])): ?>
                    <img src="../uploads/<?php echo htmlspecialchars($user_data['avatar']); ?>" alt="Avatar" width="32" height="32" class="rounded-circle me-2">
                <?php else: ?>
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white me-2" style="width: 32px; height: 32px; font-size: 14px;">
                        <?php echo strtoupper(substr($user_data['nama'], 0, 1)); ?>
                    </div>
                <?php endif; ?>
                <span class="text-dark"><?php echo htmlspecialchars($user_data['nama']); ?></span>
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

        <?php if(isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Form Artikel Baru</h5>
            </div>
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label">Judul Artikel *</label>
                                    <input type="text" class="form-control" name="judul" 
                                           placeholder="Masukkan judul artikel yang menarik" 
                                           value="<?php echo htmlspecialchars($_POST['judul'] ?? ''); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kategori *</label>
                                    <select class="form-select" name="id_kategori" required>
                                        <option value="">Pilih Kategori</option>
                                        <?php foreach($categories as $category): ?>
                                        <option value="<?php echo $category['id_kategori']; ?>" 
                                                <?php echo (($_POST['id_kategori'] ?? '') == $category['id_kategori']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category['nama_kategori']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Foto Artikel</label>
                                    <input type="file" class="form-control" name="gambar" 
                                           accept="image/jpeg,image/jpg,image/png,image/gif">
                                    <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Isi Artikel *</label>
                                    <textarea class="form-control" name="isi" rows="15" 
                                              placeholder="Tulis artikel Anda di sini..." required><?php echo htmlspecialchars($_POST['isi'] ?? ''); ?></textarea>
                                </div>

                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>Catatan:</strong> Artikel akan disimpan sebagai draft dan menunggu review dari guru/admin sebelum dipublikasikan.
                                </div>

                                <div class="text-end">
                                    <a href="dashboard.php" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-check"></i> Simpan Artikel
                                    </button>
                                </div>
                            </form>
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
