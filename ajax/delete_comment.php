<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    exit;
}

// Validasi role - hanya admin, guru, dan siswa yang bisa hapus komentar
if (!in_array($_SESSION['user_role'], ['admin', 'guru', 'siswa'])) {
    echo json_encode(['success' => false, 'message' => 'Anda tidak memiliki akses untuk menghapus komentar']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$comment_id = isset($_POST['comment_id']) ? (int)$_POST['comment_id'] : 0;
$user_id = (int)$_SESSION['user_id'];

if ($comment_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid comment ID']);
    exit;
}

try {
    // Check if comment belongs to current user
    $check = $pdo->prepare("SELECT id_user FROM komentar WHERE id_komentar = ?");
    $check->execute([$comment_id]);
    $comment = $check->fetch();
    
    if (!$comment) {
        echo json_encode(['success' => false, 'message' => 'Komentar tidak ditemukan']);
        exit;
    }
    
    if ($comment['id_user'] != $user_id) {
        echo json_encode(['success' => false, 'message' => 'Anda tidak memiliki izin untuk menghapus komentar ini']);
        exit;
    }
    
    // Delete comment
    $delete = $pdo->prepare("DELETE FROM komentar WHERE id_komentar = ?");
    $delete->execute([$comment_id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Komentar berhasil dihapus'
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>