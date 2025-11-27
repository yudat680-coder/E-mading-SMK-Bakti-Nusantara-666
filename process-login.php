<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        header('Location: login.php?error=Username dan password harus diisi');
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['user_name'] = $user['nama'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['logged_in'] = true;
            
            // Log aktivitas
            $log_stmt = $pdo->prepare("INSERT INTO log_aktivitas (id_user, aksi) VALUES (?, 'Login')");
            $log_stmt->execute([$user['id_user']]);
            
            // Redirect berdasarkan role
            switch ($user['role']) {
                case 'admin':
                    header('Location: admin/dashboard.php');
                    break;
                case 'guru':
                    header('Location: guru/dashboard.php');
                    break;
                case 'siswa':
                    header('Location: siswa/dashboard.php');
                    break;
                default:
                    header('Location: index.php');
            }
            exit;
        }
    } catch(PDOException $e) {
        header('Location: login.php?error=Terjadi kesalahan sistem');
        exit;
    }
    
    header('Location: login.php?error=Username atau password salah');
    exit;
}

header('Location: login.php');
exit;
?>