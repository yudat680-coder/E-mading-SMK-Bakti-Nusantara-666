<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (file_exists('config/database.php')) {
    require_once 'config/database.php';
} elseif (file_exists('../config/database.php')) {
    require_once '../config/database.php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'E-Mading Digital - Portal Berita Sekolah'; ?></title>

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
        body { font-family: 'Inter', sans-serif; line-height: 1.6; color: var(--text-dark); background: var(--bg-light); }
        
        /* Header */
        .navbar { background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); padding: 1rem 0; box-shadow: 0 2px 20px rgba(37, 99, 235, 0.1); }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; color: white !important; }
        .navbar-nav .nav-link { color: rgba(255,255,255,0.9) !important; font-weight: 500; margin: 0 0.5rem; transition: all 0.3s; }
        .navbar-nav .nav-link:hover { color: white !important; transform: translateY(-1px); }
        .btn-outline-light { border: 2px solid rgba(255,255,255,0.3); color: white; font-weight: 500; }
        .btn-outline-light:hover { background: white; color: var(--primary-color); }
        
        /* Content */
        .main-content { min-height: calc(100vh - 200px); padding: 2rem 0; }
        .page-header { background: white; padding: 2rem 0; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .page-title { font-size: 2.5rem; font-weight: 700; color: var(--text-dark); margin-bottom: 0.5rem; }
        .page-subtitle { color: var(--text-light); font-size: 1.1rem; }
        
        /* Cards */
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 25px rgba(0,0,0,0.08); transition: all 0.3s; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.15); }
        
        /* Buttons */
        .btn-primary { background: var(--primary-color); border: none; border-radius: 8px; font-weight: 500; }
        .btn-primary:hover { background: var(--secondary-color); }
        
        /* Footer */
        .footer { background: linear-gradient(135deg, var(--text-dark) 0%, #111827 100%); color: white; padding: 3rem 0 1rem; margin-top: 4rem; }
        .footer h5 { font-weight: 600; margin-bottom: 1rem; }
        .footer a { color: rgba(255,255,255,0.7); text-decoration: none; transition: color 0.3s; }
        .footer a:hover { color: white; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); margin-top: 2rem; padding-top: 1rem; text-align: center; color: rgba(255,255,255,0.7); }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo isset($base_url) ? $base_url : ''; ?>index.php">
                E-Mading Digital
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?php echo isset($base_url) ? $base_url : ''; ?>index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo isset($base_url) ? $base_url : ''; ?>prestasi.php">Prestasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo isset($base_url) ? $base_url : ''; ?>kegiatan.php">Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo isset($base_url) ? $base_url : ''; ?>opini.php">Opini</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo isset($base_url) ? $base_url : ''; ?>informasi.php">Informasi</a></li>
                </ul>
                
                <div class="d-flex gap-2">
                    <?php if(isset($_SESSION['user_id']) && isset($_SESSION['user_role'])): ?>
                        <a href="<?php echo isset($base_url) ? $base_url : ''; ?><?php echo htmlspecialchars($_SESSION['user_role']); ?>/dashboard.php" class="btn btn-outline-light">Dashboard</a>
                        <a href="<?php echo isset($base_url) ? $base_url : ''; ?>logout.php" class="btn btn-light">Logout</a>
                    <?php else: ?>
                        <a href="<?php echo isset($base_url) ? $base_url : ''; ?>login.php" class="btn btn-outline-light">Login</a>
                        <a href="<?php echo isset($base_url) ? $base_url : ''; ?>register.php" class="btn btn-light">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>