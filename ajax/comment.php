<?php
session_start();
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    exit;
}

// Validasi role - hanya admin, guru, dan siswa yang bisa komentar
if (!in_array($_SESSION['user_role'], ['admin', 'guru', 'siswa'])) {
    echo json_encode(['success' => false, 'message' => 'Anda tidak memiliki akses untuk memberikan komentar']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$article_id = isset($_POST['article_id']) ? (int)$_POST['article_id'] : 0;
$comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
$user_id = (int)$_SESSION['user_id'];

if ($article_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid article ID']);
    exit;
}

if (empty($comment)) {
    echo json_encode(['success' => false, 'message' => 'Komentar tidak boleh kosong']);
    exit;
}

try {
    // Check which column exists for comment content
    $check_column = $pdo->query("SHOW COLUMNS FROM komentar LIKE 'komentar'");
    $comment_column = $check_column->rowCount() > 0 ? 'komentar' : 'isi_komentar';
    
    $insert = $pdo->prepare("INSERT INTO komentar (id_artikel, id_user, $comment_column) VALUES (?, ?, ?)");
    $insert->execute([$article_id, $user_id, $comment]);
    
    $user = $pdo->prepare("SELECT nama, avatar FROM users WHERE id_user = ?");
    $user->execute([$user_id]);
    $user_data = $user->fetch();
    
    echo json_encode([
        'status' => 'success',
        'success' => true,
        'comment' => [
            'id' => $pdo->lastInsertId(),
            'content' => htmlspecialchars($comment),
            'user_name' => htmlspecialchars($user_data['nama']),
            'avatar' => $user_data['avatar'],
            'date' => date('d F Y, H:i')
        ]
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
