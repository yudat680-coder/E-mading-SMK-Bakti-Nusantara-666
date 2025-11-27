<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getConnection();

// Ambil notifikasi user
$query = "SELECT n.*, a.judul as judul_artikel 
          FROM notifikasi n 
          LEFT JOIN artikel a ON n.id_artikel = a.id_artikel 
          WHERE n.id_user = ? 
          ORDER BY n.created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute([$_SESSION['user_id']]);
$notifikasi = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tandai semua sebagai dibaca
$query = "UPDATE notifikasi SET is_read = 1 WHERE id_user = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$_SESSION['user_id']]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - E-Mading</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <h1>Notifikasi</h1>
        
        <?php if (empty($notifikasi)): ?>
            <p>Tidak ada notifikasi.</p>
        <?php else: ?>
            <?php foreach ($notifikasi as $notif): ?>
                <div class="notifikasi-item <?= $notif['tipe'] ?>">
                    <h4><?= htmlspecialchars($notif['judul']) ?></h4>
                    <p><?= htmlspecialchars($notif['pesan']) ?></p>
                    <small><?= date('d/m/Y H:i', strtotime($notif['created_at'])) ?></small>
                    <?php if ($notif['id_artikel']): ?>
                        <a href="detail_artikel.php?id=<?= $notif['id_artikel'] ?>">Lihat Artikel</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
