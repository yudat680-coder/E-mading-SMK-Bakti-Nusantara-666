<?php
session_start();
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    exit;
}

// Validasi role - hanya admin, guru, dan siswa yang bisa like
if (!in_array($_SESSION['user_role'], ['admin', 'guru', 'siswa'])) {
    echo json_encode(['success' => false, 'message' => 'Anda tidak memiliki akses untuk melakukan like']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$article_id = isset($_POST['article_id']) ? (int)$_POST['article_id'] : 0;
$user_id = (int)$_SESSION['user_id'];

if ($article_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid article ID']);
    exit;
}

try {
    $check = $pdo->prepare("SELECT id_like FROM likes WHERE id_artikel = ? AND id_user = ?");
    $check->execute([$article_id, $user_id]);
    $existing = $check->fetch();
    
    if ($existing) {
        $delete = $pdo->prepare("DELETE FROM likes WHERE id_artikel = ? AND id_user = ?");
        $delete->execute([$article_id, $user_id]);
        $liked = false;
    } else {
        $insert = $pdo->prepare("INSERT INTO likes (id_artikel, id_user) VALUES (?, ?)");
        $insert->execute([$article_id, $user_id]);
        $liked = true;
    }
    
    $count = $pdo->prepare("SELECT COUNT(*) as total FROM likes WHERE id_artikel = ?");
    $count->execute([$article_id]);
    $total = $count->fetch()['total'];
    
    echo json_encode([
        'status' => 'success',
        'success' => true,
        'action' => $liked ? 'liked' : 'unliked',
        'liked' => $liked,
        'total' => (int)$total,
        'total_likes' => (int)$total
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
