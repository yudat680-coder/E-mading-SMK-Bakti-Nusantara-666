<?php
session_start();
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    exit;
}

// Validasi role - hanya admin, guru, dan siswa yang bisa edit komentar
if (!in_array($_SESSION['user_role'], ['admin', 'guru', 'siswa'])) {
    echo json_encode(['success' => false, 'message' => 'Anda tidak memiliki akses untuk mengedit komentar']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

// Get and validate comment_id
$comment_id_raw = $_POST['comment_id'] ?? '';
$comment_id = is_numeric($comment_id_raw) ? (int)$comment_id_raw : 0;
$new_comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
$user_id = (int)$_SESSION['user_id'];

// Debug logging
error_log("Edit comment - Raw ID: '$comment_id_raw', Parsed ID: $comment_id, User: $user_id");

if ($comment_id <= 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid comment ID', 
        'debug' => [
            'raw_id' => $comment_id_raw,
            'parsed_id' => $comment_id,
            'post_data' => $_POST
        ]
    ]);
    exit;
}

if (empty($new_comment)) {
    echo json_encode(['success' => false, 'message' => 'Komentar tidak boleh kosong']);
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
        echo json_encode(['success' => false, 'message' => 'Anda tidak memiliki izin untuk mengedit komentar ini']);
        exit;
    }
    
    // Check which column exists for comment content
    $check_column = $pdo->query("SHOW COLUMNS FROM komentar LIKE 'komentar'");
    $comment_column = $check_column->rowCount() > 0 ? 'komentar' : 'isi_komentar';
    
    // Update comment
    $update = $pdo->prepare("UPDATE komentar SET $comment_column = ? WHERE id_komentar = ?");
    $update->execute([$new_comment, $comment_id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Komentar berhasil diperbarui',
        'comment' => htmlspecialchars($new_comment)
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>