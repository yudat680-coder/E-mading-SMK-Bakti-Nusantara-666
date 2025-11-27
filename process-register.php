<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'siswa';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $agree_terms = isset($_POST['agree_terms']);
    
    // Validasi input dengan pesan yang lebih spesifik
    $missing_fields = [];
    if (empty($nama)) $missing_fields[] = 'Nama';
    if (empty($username)) $missing_fields[] = 'Username';
    if (empty($email)) $missing_fields[] = 'Email';
    if (empty($password)) $missing_fields[] = 'Password';
    if (empty($confirm_password)) $missing_fields[] = 'Konfirmasi Password';
    
    if (!empty($missing_fields)) {
        $error_msg = 'Field yang harus diisi: ' . implode(', ', $missing_fields);
        header('Location: register.php?error=' . urlencode($error_msg));
        exit;
    }
    
    if (!$agree_terms) {
        header('Location: register.php?error=Anda harus menyetujui syarat dan ketentuan');
        exit;
    }
    
    if ($password !== $confirm_password) {
        header('Location: register.php?error=Password dan konfirmasi password tidak cocok');
        exit;
    }
    
    if (strlen($password) < 6) {
        header('Location: register.php?error=Password minimal 6 karakter');
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: register.php?error=Format email tidak valid');
        exit;
    }
    
    // Validasi username (hanya huruf, angka, underscore)
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        header('Location: register.php?error=Username hanya boleh mengandung huruf, angka, dan underscore');
        exit;
    }
    
    if (strlen($username) < 3 || strlen($username) > 20) {
        header('Location: register.php?error=Username harus 3-20 karakter');
        exit;
    }
    
    try {
        // Cek apakah username sudah ada
        $stmt = $pdo->prepare("SELECT id_user FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            header('Location: register.php?error=Username sudah digunakan');
            exit;
        }
        
        // Cek apakah email sudah ada
        $stmt = $pdo->prepare("SELECT id_user FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            header('Location: register.php?error=Email sudah terdaftar');
            exit;
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Validasi role
        if (!in_array($role, ['siswa', 'guru'])) {
            $role = 'siswa'; // Default ke siswa jika role tidak valid
        }
        
        // Insert user baru
        $stmt = $pdo->prepare("INSERT INTO users (nama, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nama, $username, $email, $hashed_password, $role]);
        
        $user_id = $pdo->lastInsertId();
        
        // Log aktivitas registrasi
        $log_stmt = $pdo->prepare("INSERT INTO log_aktivitas (id_user, aksi) VALUES (?, 'Registrasi')");
        $log_stmt->execute([$user_id]);
        
        // Redirect ke login dengan pesan sukses
        header('Location: login.php?success=Akun berhasil dibuat! Silakan login dengan akun Anda');
        exit;
        
    } catch(PDOException $e) {
        // Log error untuk debugging
        error_log("Registration error: " . $e->getMessage());
        
        // Cek jika error karena duplicate entry
        if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
            if (strpos($e->getMessage(), 'username') !== false) {
                header('Location: register.php?error=Username sudah digunakan');
            } elseif (strpos($e->getMessage(), 'email') !== false) {
                header('Location: register.php?error=Email sudah terdaftar');
            } else {
                header('Location: register.php?error=Data sudah ada dalam sistem');
            }
        } else {
            header('Location: register.php?error=Terjadi kesalahan sistem. Silakan coba lagi');
        }
        exit;
    }
}

// Jika bukan POST request, redirect ke register
header('Location: register.php');
exit;
?>