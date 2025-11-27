<?php
// File untuk memperbaiki masalah database
ob_start();
echo "<h2>Memperbaiki Database E-Mading</h2>";

// Cek koneksi ke MySQL tanpa database spesifik
try {
    $pdo_check = new PDO("mysql:host=localhost;charset=utf8", "root", "");
    $pdo_check->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✓ Koneksi ke MySQL berhasil</p>";
    
    // Buat database jika belum ada
    $pdo_check->exec("CREATE DATABASE IF NOT EXISTS e_mading");
    echo "<p style='color: green;'>✓ Database 'e_mading' berhasil dibuat/sudah ada</p>";
    
    // Gunakan database e_mading
    $pdo_check->exec("USE e_mading");
    
    // Buat tabel users
    $pdo_check->exec("CREATE TABLE IF NOT EXISTS users (
        id_user INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'guru', 'siswa') NOT NULL,
        avatar VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<p style='color: green;'>✓ Tabel 'users' berhasil dibuat</p>";
    
    // Buat tabel kategori
    $pdo_check->exec("CREATE TABLE IF NOT EXISTS kategori (
        id_kategori INT AUTO_INCREMENT PRIMARY KEY,
        nama_kategori VARCHAR(50) NOT NULL,
        deskripsi TEXT,
        icon VARCHAR(50) DEFAULT 'fas fa-file-alt'
    )");
    echo "<p style='color: green;'>✓ Tabel 'kategori' berhasil dibuat</p>";
    
    // Buat tabel artikel
    $pdo_check->exec("CREATE TABLE IF NOT EXISTS artikel (
        id_artikel INT AUTO_INCREMENT PRIMARY KEY,
        judul VARCHAR(255) NOT NULL,
        konten TEXT NOT NULL,
        gambar VARCHAR(255),
        id_user INT,
        id_kategori INT,
        status ENUM('draft', 'pending', 'publish', 'rejected') DEFAULT 'draft',
        tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        views INT DEFAULT 0,
        FOREIGN KEY (id_user) REFERENCES users(id_user),
        FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
    )");
    echo "<p style='color: green;'>✓ Tabel 'artikel' berhasil dibuat</p>";
    
    // Buat tabel likes
    $pdo_check->exec("CREATE TABLE IF NOT EXISTS likes (
        id_like INT AUTO_INCREMENT PRIMARY KEY,
        id_artikel INT,
        id_user INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_artikel) REFERENCES artikel(id_artikel) ON DELETE CASCADE,
        FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
        UNIQUE KEY unique_like (id_artikel, id_user)
    )");
    echo "<p style='color: green;'>✓ Tabel 'likes' berhasil dibuat</p>";
    
    // Buat tabel komentar
    $pdo_check->exec("CREATE TABLE IF NOT EXISTS komentar (
        id_komentar INT AUTO_INCREMENT PRIMARY KEY,
        id_artikel INT,
        id_user INT,
        komentar TEXT NOT NULL,
        tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_artikel) REFERENCES artikel(id_artikel) ON DELETE CASCADE,
        FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
    )");
    echo "<p style='color: green;'>✓ Tabel 'komentar' berhasil dibuat</p>";
    
    // Insert kategori default jika belum ada
    $check_kategori = $pdo_check->query("SELECT COUNT(*) FROM kategori")->fetchColumn();
    if ($check_kategori == 0) {
        $pdo_check->exec("INSERT INTO kategori (nama_kategori, deskripsi, icon) VALUES 
            ('Prestasi', 'Berbagai pencapaian dan prestasi siswa', 'fas fa-trophy'),
            ('Kegiatan', 'Dokumentasi kegiatan sekolah', 'fas fa-calendar-alt'),
            ('Opini', 'Pemikiran dan pandangan siswa', 'fas fa-edit'),
            ('Informasi', 'Informasi penting sekolah', 'fas fa-info-circle')");
        echo "<p style='color: green;'>✓ Data kategori default berhasil ditambahkan</p>";
    }
    
    // Insert user admin default jika belum ada
    $check_admin = $pdo_check->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
    if ($check_admin == 0) {
        $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo_check->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)")
                  ->execute(['Administrator', 'admin@emading.com', $admin_password, 'admin']);
        echo "<p style='color: green;'>✓ User admin default berhasil dibuat</p>";
        echo "<p style='color: blue;'>Login admin: admin@emading.com / admin123</p>";
    }
    
    echo "<h3 style='color: green;'>✅ Database berhasil diperbaiki!</h3>";
    echo "<p><a href='index.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Kembali ke Beranda</a></p>";
    ob_end_flush();
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<h3>Solusi:</h3>";
    echo "<ol>";
    echo "<li>Pastikan XAMPP sudah dijalankan</li>";
    echo "<li>Pastikan MySQL service aktif di XAMPP Control Panel</li>";
    echo "<li>Cek apakah port 3306 tidak digunakan aplikasi lain</li>";
    echo "</ol>";
}
?>