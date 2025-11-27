<?php
require_once 'config/database.php';

try {
    // Cek struktur tabel kategori
    $stmt = $pdo->query("DESCRIBE kategori");
    $columns = $stmt->fetchAll();
    
    echo "<h3>Struktur Tabel Kategori:</h3>";
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "<td>{$col['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Cek data kategori
    echo "<h3>Data Kategori:</h3>";
    $stmt = $pdo->query("SELECT * FROM kategori");
    $categories = $stmt->fetchAll();
    
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Icon</th><th>Color</th></tr>";
    foreach ($categories as $cat) {
        echo "<tr>";
        echo "<td>{$cat['id_kategori']}</td>";
        echo "<td>{$cat['nama_kategori']}</td>";
        echo "<td>" . ($cat['icon'] ?? 'NULL') . "</td>";
        echo "<td>" . ($cat['color'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>