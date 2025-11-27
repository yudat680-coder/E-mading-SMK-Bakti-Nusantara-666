<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$article_id = isset($_GET['article_id']) ? (int)$_GET['article_id'] : 0;

if ($article_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid article ID']);
    exit;
}

try {
    // Get likes count
    $count_stmt = $pdo->prepare("SELECT COUNT(*) as total FROM likes WHERE id_artikel = ?");
    $count_stmt->execute([$article_id]);
    $total_likes = $count_stmt->fetch()['total'];
    
    // Get comments count
    $comments_stmt = $pdo->prepare("SELECT COUNT(*) as total FROM komentar WHERE id_artikel = ?");
    $comments_stmt->execute([$article_id]);
    $total_comments = $comments_stmt->fetch()['total'];
    
    echo json_encode([
        'success' => true,
        'likes' => $total_likes,
        'comments' => $total_comments
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>