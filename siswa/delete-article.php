<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'siswa') {
    header('Location: ../login.php');
    exit;
}

$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($article_id <= 0) {
    header('Location: my-articles.php?error=ID artikel tidak valid');
    exit;
}

try {
    // Start transaction
    $pdo->beginTransaction();
    
    // Verify ownership before delete
    $check_stmt = $pdo->prepare("SELECT id_artikel FROM artikel WHERE id_artikel = ? AND id_user = ?");
    $check_stmt->execute([$article_id, $_SESSION['user_id']]);
    
    if (!$check_stmt->fetch()) {
        $pdo->rollback();
        header('Location: my-articles.php?error=Artikel tidak ditemukan atau bukan milik Anda');
        exit;
    }
    
    // Delete related data first (ignore errors if tables don't exist)
    try {
        $pdo->prepare("DELETE FROM notifications WHERE id_artikel = ?")->execute([$article_id]);
    } catch (Exception $e) {
        // Ignore if notifications table has issues
    }
    
    try {
        $pdo->prepare("DELETE FROM likes WHERE id_artikel = ?")->execute([$article_id]);
    } catch (Exception $e) {
        // Ignore if likes table has issues
    }
    
    try {
        $pdo->prepare("DELETE FROM komentar WHERE id_artikel = ?")->execute([$article_id]);
    } catch (Exception $e) {
        // Ignore if komentar table has issues
    }
    
    // Delete article
    $delete_stmt = $pdo->prepare("DELETE FROM artikel WHERE id_artikel = ? AND id_user = ?");
    if ($delete_stmt->execute([$article_id, $_SESSION['user_id']])) {
        $pdo->commit();
        header('Location: my-articles.php?success=Artikel berhasil dihapus');
    } else {
        $pdo->rollback();
        header('Location: my-articles.php?error=Gagal menghapus artikel');
    }
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollback();
    }
    error_log("Delete article error: " . $e->getMessage());
    header('Location: my-articles.php?error=Terjadi kesalahan: ' . urlencode($e->getMessage()));
}
exit;
?>