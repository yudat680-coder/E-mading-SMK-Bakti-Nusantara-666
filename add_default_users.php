<?php
require_once 'config/database.php';

try {
    // Cek apakah sudah ada user admin
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'admin'");
    $stmt->execute();
    $admin_count = $stmt->fetchColumn();
    
    if ($admin_count == 0) {
        // Tambah user admin default
        $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (nama, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['Administrator', 'admin', 'admin@sekolah.sch.id', $admin_password, 'admin']);
        echo "✓ User admin berhasil ditambahkan (username: admin, password: admin123)<br>";
    } else {
        echo "✓ User admin sudah ada<br>";
    }
    
    // Cek apakah sudah ada user guru
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'guru'");
    $stmt->execute();
    $guru_count = $stmt->fetchColumn();
    
    if ($guru_count == 0) {
        // Tambah user guru default
        $guru_password = password_hash('guru123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (nama, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['Pak Budi Santoso', 'guru1', 'budi@sekolah.sch.id', $guru_password, 'guru']);
        echo "✓ User guru berhasil ditambahkan (username: guru1, password: guru123)<br>";
    } else {
        echo "✓ User guru sudah ada<br>";
    }
    
    // Cek apakah sudah ada user siswa
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'siswa'");
    $stmt->execute();
    $siswa_count = $stmt->fetchColumn();
    
    if ($siswa_count == 0) {
        // Tambah user siswa default
        $siswa_password = password_hash('siswa123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (nama, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['Andi Pratama', 'siswa1', 'andi@student.sch.id', $siswa_password, 'siswa']);
        echo "✓ User siswa berhasil ditambahkan (username: siswa1, password: siswa123)<br>";
    } else {
        echo "✓ User siswa sudah ada<br>";
    }
    
    echo "<br><strong>Setup selesai!</strong><br>";
    echo "<a href='login.php'>← Kembali ke Login</a> | ";
    echo "<a href='register.php'>Daftar Akun Baru →</a>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>