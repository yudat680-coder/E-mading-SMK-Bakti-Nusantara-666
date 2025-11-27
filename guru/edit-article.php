<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'guru') {
    header('Location: ../login.php');
    exit;
}

$article_id = $_GET['id'] ?? '';
if (!$article_id) {
    header('Location: my-articles.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM artikel WHERE id_artikel = ? AND id_user = ?");
$stmt->execute([$article_id, $_SESSION['user_id']]);
$article = $stmt->fetch();

if (!$article) {
    header('Location: my-articles.php');
    exit;
}

$categories = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $id_kategori = $_POST['id_kategori'] ?? '';
    $gambar = $article['gambar'];
    
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $upload_dir = '../uploads/';
        $file_extension = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array(strtolower($file_extension), $allowed)) {
            $new_filename = 'article_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $new_filename)) {
                if ($gambar && file_exists('../' . $gambar)) {
                    unlink('../' . $gambar);
                }
                $gambar = 'uploads/' . $new_filename;
            }
        }
    }
    
    if (!empty($judul) && !empty($isi) && !empty($id_kategori)) {
        $stmt = $pdo->prepare("UPDATE artikel SET judul = ?, konten = ?, id_kategori = ?, gambar = ? WHERE id_artikel = ?");
        $stmt->execute([$judul, $isi, $id_kategori, $gambar, $article_id]);
        header('Location: my-articles.php?success=Artikel berhasil diupdate');
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Edit Artikel | E-Mading</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="icon" href="../assets/images/logoikon/baknews.png" type="image/x-icon" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" />
    <link rel="stylesheet" href="../dist/assets/fonts/tabler-icons.min.css" />
    <link rel="stylesheet" href="../dist/assets/fonts/feather.css" />
    <link rel="stylesheet" href="../dist/assets/fonts/fontawesome.css" />
    <link rel="stylesheet" href="../dist/assets/fonts/material.css" />
    <link rel="stylesheet" href="../dist/assets/css/style.css" />
    <link rel="stylesheet" href="../dist/assets/css/style-preset.css" />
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

<?php
// Get user profile
$user_stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
$user_stmt->execute([$_SESSION['user_id']]);
$user = $user_stmt->fetch();
?>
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
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Form Artikel</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label">Judul Artikel <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="judul" placeholder="Masukkan judul artikel yang menarik" value="<?php echo htmlspecialchars($article['judul']); ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-select" name="id_kategori" required>
                                        <option value="">Pilih Kategori</option>
                                        <?php foreach($categories as $cat): ?>
                                        <option value="<?php echo $cat['id_kategori']; ?>" <?php echo $cat['id_kategori'] == $article['id_kategori'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat['nama_kategori']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Foto Artikel</label>
                                    <?php if($article['gambar']): ?>
                                    <div class="mb-2">
                                        <img src="../<?php echo $article['gambar']; ?>" class="img-thumbnail" style="max-height: 200px;">
                                        <p class="text-muted small mt-1">Foto saat ini</p>
                                    </div>
                                    <?php endif; ?>
                                    <input type="file" class="form-control" name="gambar" accept="image/jpeg,image/jpg,image/png,image/gif">
                                    <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Isi Artikel <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="isi" rows="15" placeholder="Tulis artikel Anda di sini..." required><?php echo htmlspecialchars($article['konten']); ?></textarea>
                                </div>
                                
                                <div class="alert alert-info d-flex align-items-center" role="alert">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <span>Artikel guru akan langsung dipublikasikan.</span>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-secondary" onclick="window.location.href='my-articles.php'">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Simpan & Publish
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="pc-footer">
        <div class="footer-wrapper container-fluid">
            <div class="row">
                <div class="col-sm-6 my-1">
                    <p class="m-0">E-Mading &#9829; Guru Dashboard</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="../dist/assets/js/plugins/popper.min.js"></script>
    <script src="../dist/assets/js/plugins/simplebar.min.js"></script>
    <script src="../dist/assets/js/plugins/bootstrap.min.js"></script>
    <script src="../dist/assets/js/script.js"></script>
    <script src="../dist/assets/js/theme.js"></script>
</body>
</html>
