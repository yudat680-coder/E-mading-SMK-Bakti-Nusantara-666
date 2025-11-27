<?php
require_once 'config/database.php';

try {
    // Cek apakah kolom icon dan color sudah ada
    $stmt = $pdo->query("SHOW COLUMNS FROM kategori LIKE 'icon'");
    $icon_exists = $stmt->fetch();
    
    $stmt = $pdo->query("SHOW COLUMNS FROM kategori LIKE 'color'");
    $color_exists = $stmt->fetch();
    
    // Tambah kolom jika belum ada
    if (!$icon_exists) {
        $pdo->exec("ALTER TABLE kategori ADD COLUMN icon VARCHAR(50) DEFAULT 'zmdi-tag'");
        echo "Kolom 'icon' berhasil ditambahkan<br>";
    } else {
        echo "Kolom 'icon' sudah ada<br>";
    }
    
    if (!$color_exists) {
        $pdo->exec("ALTER TABLE kategori ADD COLUMN color VARCHAR(20) DEFAULT 'cl12'");
        echo "Kolom 'color' berhasil ditambahkan<br>";
    } else {
        echo "Kolom 'color' sudah ada<br>";
    }
    
    // Update data yang belum memiliki icon dan color
    $pdo->exec("UPDATE kategori SET icon = 'zmdi-tag' WHERE icon IS NULL OR icon = ''");
    $pdo->exec("UPDATE kategori SET color = 'cl12' WHERE color IS NULL OR color = ''");
    
    // Set icon dan color yang sesuai untuk kategori yang ada
    $updates = [
        'Prestasi' => ['icon' => 'zmdi-trophy', 'color' => 'cl12'],
        'Kegiatan' => ['icon' => 'zmdi-calendar-note', 'color' => 'cl13'],
        'Opini' => ['icon' => 'zmdi-edit', 'color' => 'cl14'],
        'Informasi' => ['icon' => 'zmdi-info-outline', 'color' => 'cl17'],
        'Karya Siswa' => ['icon' => 'zmdi-collection-text', 'color' => 'cl18']
    ];
    
    foreach ($updates as $nama => $data) {
        $stmt = $pdo->prepare("UPDATE kategori SET icon = ?, color = ? WHERE nama_kategori = ?");
        $stmt->execute([$data['icon'], $data['color'], $nama]);
    }
    
    echo "Tabel kategori berhasil diperbaiki!<br>";
    echo "<a href='admin/categories.php'>Kembali ke Kelola Kategori</a>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>