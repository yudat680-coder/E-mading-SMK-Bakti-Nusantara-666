<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get user profile for header
$user_stmt = $pdo->prepare("SELECT nama, avatar FROM users WHERE id_user = ?");
$user_stmt->execute([$_SESSION['user_id']]);
$user_header = $user_stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    
    // Handle avatar upload
    $avatar = isset($user['avatar']) ? $user['avatar'] : null;
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['avatar']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = 'avatar_' . $user_id . '_' . time() . '.' . $ext;
            $upload_path = '../uploads/' . $new_filename;
            
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_path)) {
                // Delete old avatar
                if ($avatar && file_exists('../uploads/' . $avatar)) {
                    unlink('../uploads/' . $avatar);
                }
                $avatar = $new_filename;
            }
        }
    }
    
    if (!empty($nama)) {
        // Check if avatar column exists
        try {
            $check_column = $pdo->query("SHOW COLUMNS FROM users LIKE 'avatar'");
            if ($check_column->rowCount() > 0) {
                $update = $pdo->prepare("UPDATE users SET nama = ?, email = ?, avatar = ? WHERE id_user = ?");
                $update->execute([$nama, $email, $avatar, $user_id]);
            } else {
                $update = $pdo->prepare("UPDATE users SET nama = ?, email = ? WHERE id_user = ?");
                $update->execute([$nama, $email, $user_id]);
            }
        } catch (Exception $e) {
            $update = $pdo->prepare("UPDATE users SET nama = ?, email = ? WHERE id_user = ?");
            $update->execute([$nama, $email, $user_id]);
        }
        $success = "Profil berhasil diperbarui";
        
        // Refresh data
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        $_SESSION['user_name'] = $user['nama'];
        
        // Force page reload to update header avatar
        header('Location: profile.php?updated=1');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | E-Mading</title>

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
                <a href="reports.php" class="nav-link">
                    <i class="fas fa-chart-bar"></i>Laporan
                </a>
            </div>
            
            <div class="nav-section">Akun</div>
            <div class="nav-item">
                <a href="profile.php" class="nav-link active">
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
        <div class="header-title">Profil Saya</div>
        <div class="dropdown">
            <a class="d-flex align-items-center text-decoration-none" href="#" role="button" data-bs-toggle="dropdown">
                <?php if (!empty($user_header['avatar']) && file_exists('../uploads/'.$user_header['avatar'])): ?>
                    <img src="../uploads/<?php echo htmlspecialchars($user_header['avatar']); ?>" alt="Avatar" width="32" height="32" class="rounded-circle me-2">
                <?php else: ?>
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white me-2" style="width: 32px; height: 32px; font-size: 14px;">
                        <?php echo strtoupper(substr($user_header['nama'], 0, 1)); ?>
                    </div>
                <?php endif; ?>
                <span class="text-dark"><?php echo htmlspecialchars($user_header['nama']); ?></span>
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
                        <div class="col-md-8 offset-md-2">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Profil Saya</h5>
                                </div>
                                <div class="card-body">
                                    <?php if (isset($success)): ?>
                                    <div class="alert alert-success"><?php echo $success; ?></div>
                                    <?php endif; ?>
                                    <?php if (isset($_GET['updated'])): ?>
                                    <div class="alert alert-success">Profil berhasil diperbarui</div>
                                    <?php endif; ?>
                                    
                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="text-center mb-4">
                                            <div class="avatar-preview mb-3">
                                                <?php if (isset($user['avatar']) && $user['avatar']): ?>
                                                <img src="../uploads/<?php echo $user['avatar']; ?>" class="img-radius" width="120" height="120" style="object-fit: cover; border-radius: 50%;">
                                                <?php else: ?>
                                                <div class="avtar avtar-xl bg-primary text-white d-flex align-items-center justify-content-center mx-auto" style="font-size: 48px;">
                                                    <?php echo strtoupper(substr($user['nama'], 0, 1)); ?>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="form-group">
                                                <input type="file" name="avatar" class="form-control" accept="image/*">
                                                <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF (Max: 2MB)</small>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label class="form-label">Nama Lengkap</label>
                                            <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label class="form-label">Username</label>
                                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                                            <small class="form-text text-muted">Username tidak dapat diubah</small>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label class="form-label">Role</label>
                                            <input type="text" class="form-control" value="<?php echo ucfirst($user['role']); ?>" readonly>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label class="form-label">Bergabung Sejak</label>
                                            <input type="text" class="form-control" value="<?php echo date('d F Y', strtotime($user['created_at'])); ?>" readonly>
                                        </div>
                                        
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-primary">Perbarui Profil</button>
                                            <a href="dashboard.php" class="btn btn-outline-secondary">Kembali</a>
                                        </div>
                                    </form>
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
