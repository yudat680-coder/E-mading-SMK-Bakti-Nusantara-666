<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'guru') {
    header('Location: ../login.php');
    exit;
}

$id = $_GET['id'] ?? '';

if (empty($id)) {
    header('Location: my-articles.php?error=ID artikel tidak valid');
    exit;
}

try {
    $pdo->beginTransaction();
    
    // Cek apakah artikel milik guru yang login
    $stmt = $pdo->prepare("SELECT gambar FROM artikel WHERE id_artikel = ? AND id_user = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $article = $stmt->fetch();
    
    if (!$article) {
        header('Location: my-articles.php?error=Artikel tidak ditemukan atau bukan milik Anda');
        exit;
    }
    
    // Hapus data terkait terlebih dahulu
    $pdo->prepare("DELETE FROM notifications WHERE id_artikel = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM komentar WHERE id_artikel = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM likes WHERE id_artikel = ?")->execute([$id]);
    
    // Hapus artikel
    $stmt = $pdo->prepare("DELETE FROM artikel WHERE id_artikel = ? AND id_user = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    
    $pdo->commit();
    
    // Hapus file gambar jika ada
    if ($article['gambar'] && file_exists('../uploads/' . $article['gambar'])) {
        unlink('../uploads/' . $article['gambar']);
    }
    
    header('Location: my-articles.php?success=Artikel berhasil dihapus');
    exit;
    
} catch(PDOException $e) {
    $pdo->rollBack();
    header('Location: my-articles.php?error=Terjadi kesalahan saat menghapus artikel');
    exit;
}
?>
