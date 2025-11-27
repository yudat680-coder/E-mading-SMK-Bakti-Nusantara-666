<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($article_id <= 0) {
    header('Location: articles.php');
    exit;
}

// Get article (admin can edit any article)
$stmt = $pdo->prepare("SELECT * FROM artikel WHERE id_artikel = ?");
$stmt->execute([$article_id]);
$article = $stmt->fetch();

if (!$article) {
    header('Location: articles.php');
    exit;
}

// Get categories
$categories = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $konten = trim($_POST['konten']);
    $kategori = (int)$_POST['kategori'];
    $status = $_POST['status'] ?? 'publish';
    $gambar = $article['gambar']; // Keep existing image by default
    
    // Handle image upload
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/';
        $file_extension = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = 'article_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path)) {
                // Delete old image if exists
                if (!empty($article['gambar']) && file_exists('../uploads/' . $article['gambar'])) {
                    unlink('../uploads/' . $article['gambar']);
                }
                $gambar = $new_filename;
            }
        }
    }
    
    if (!empty($judul) && !empty($konten) && $kategori > 0) {
        $update_stmt = $pdo->prepare("UPDATE artikel SET judul = ?, konten = ?, id_kategori = ?, status = ?, gambar = ? WHERE id_artikel = ?");
        if ($update_stmt->execute([$judul, $konten, $kategori, $status, $gambar, $article_id])) {
            header('Location: articles.php?success=Artikel berhasil diupdate');
            exit;
        }
    }
}

$user_stmt = $pdo->prepare("SELECT nama, avatar FROM users WHERE id_user = ?");
$user_stmt->execute([$_SESSION['user_id']]);
$user_data = $user_stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel | E-Mading</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f8fafc;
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
        .main-content { margin-left: 260px; margin-top: 70px; padding: 2rem; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 25px rgba(0,0,0,0.08); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="dashboard.php" class="sidebar-brand">E-Mading Digital</a>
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
                <a href="articles.php" class="nav-link active">
                    <i class="fas fa-newspaper"></i>Kelola Artikel
                </a>
            </div>
            <div class="nav-item">
                <a href="categories.php" class="nav-link">
                    <i class="fas fa-tags"></i>Kelola Kategori
                </a>
            </div>
        </nav>
    </div>
    
    <div class="header">
        <div class="header-title">Edit Artikel</div>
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
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i>Profil</a></li>
                <li><a class="dropdown-item" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Artikel</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Artikel</label>
                        <input type="text" class="form-control" id="judul" name="judul" value="<?php echo htmlspecialchars($article['judul']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="kategori" name="kategori" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id_kategori']; ?>" <?php echo $cat['id_kategori'] == $article['id_kategori'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['nama_kategori']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="draft" <?php echo $article['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="publish" <?php echo $article['status'] == 'publish' ? 'selected' : ''; ?>>Publish</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar Artikel</label>
                        <?php if (!empty($article['gambar'])): ?>
                            <div class="mb-2">
                                <img src="../uploads/<?php echo htmlspecialchars($article['gambar']); ?>" alt="Current Image" style="max-width: 200px; height: auto; border-radius: 8px;">
                                <p class="text-muted small mt-1">Gambar saat ini</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                        <div class="form-text">Upload gambar baru (JPG, PNG, GIF). Kosongkan jika tidak ingin mengubah gambar.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="konten" class="form-label">Konten Artikel</label>
                        <textarea class="form-control" id="konten" name="konten" rows="10" required><?php echo htmlspecialchars($article['konten'] ?? $article['isi']); ?></textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Artikel
                        </button>
                        <a href="articles.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>