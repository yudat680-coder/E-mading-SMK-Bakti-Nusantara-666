<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'guru') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$id_artikel = $data['id_artikel'] ?? null;
$reason = $data['reason'] ?? '';

if (!$id_artikel || !$reason) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$db = new Database();
$conn = $db->getConnection();

try {
    $conn->beginTransaction();
    
    // Update status artikel
    $query = "UPDATE artikel SET status = 'rejected', approved_by = ?, approved_at = NOW(), rejection_reason = ? WHERE id_artikel = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$_SESSION['user_id'], $reason, $id_artikel]);
    
    // Ambil info artikel dan penulis
    $query = "SELECT id_user, judul FROM artikel WHERE id_artikel = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$id_artikel]);
    $artikel = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Buat notifikasi
    $query = "INSERT INTO notifications (id_user, id_artikel, type, title, message) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        $artikel['id_user'],
        $id_artikel,
        'article_rejected',
        'Artikel Ditolak',
        'Artikel Anda "' . $artikel['judul'] . '" ditolak. Alasan: ' . $reason
    ]);
    
    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Artikel berhasil ditolak']);
} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(['success' => false, 'message' => 'Gagal menolak artikel: ' . $e->getMessage()]);
}
