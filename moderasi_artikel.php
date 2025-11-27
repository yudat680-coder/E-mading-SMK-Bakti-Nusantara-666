<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'guru') {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getConnection();

// Ambil artikel pending
$query = "SELECT a.*, u.nama as penulis, k.nama_kategori 
          FROM artikel a 
          JOIN users u ON a.id_user = u.id_user 
          JOIN kategori k ON a.id_kategori = k.id_kategori 
          WHERE a.status = 'pending' 
          ORDER BY a.tanggal DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$artikel_pending = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moderasi Artikel - E-Mading</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <h1>Moderasi Artikel</h1>
        
        <?php if (empty($artikel_pending)): ?>
            <p>Tidak ada artikel yang menunggu persetujuan.</p>
        <?php else: ?>
            <?php foreach ($artikel_pending as $artikel): ?>
                <div class="artikel-card">
                    <h3><?= htmlspecialchars($artikel['judul']) ?></h3>
                    <p><strong>Penulis:</strong> <?= htmlspecialchars($artikel['penulis']) ?></p>
                    <p><strong>Kategori:</strong> <?= htmlspecialchars($artikel['nama_kategori']) ?></p>
                    <p><strong>Tanggal:</strong> <?= date('d/m/Y H:i', strtotime($artikel['tanggal'])) ?></p>
                    
                    <?php if ($artikel['gambar']): ?>
                        <img src="<?= htmlspecialchars($artikel['gambar']) ?>" alt="Gambar Artikel" style="max-width: 300px;">
                    <?php endif; ?>
                    
                    <div class="konten-preview">
                        <?= nl2br(htmlspecialchars(substr($artikel['konten'], 0, 200))) ?>...
                    </div>
                    
                    <div class="action-buttons">
                        <a href="detail_artikel.php?id=<?= $artikel['id_artikel'] ?>" class="btn btn-info">Lihat Detail</a>
                        <button onclick="approveArtikel(<?= $artikel['id_artikel'] ?>)" class="btn btn-success">Approve</button>
                        <button onclick="showRejectModal(<?= $artikel['id_artikel'] ?>)" class="btn btn-danger">Reject</button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <!-- Modal Reject -->
    <div id="rejectModal" class="modal" style="display:none;">
        <div class="modal-content">
            <h3>Alasan Penolakan</h3>
            <textarea id="rejectionReason" rows="4" placeholder="Masukkan alasan penolakan..."></textarea>
            <div class="modal-buttons">
                <button onclick="rejectArtikel()" class="btn btn-danger">Kirim</button>
                <button onclick="closeModal()" class="btn btn-secondary">Batal</button>
            </div>
        </div>
    </div>
    
    <script>
        let currentArtikelId = null;
        
        function approveArtikel(id) {
            if (confirm('Approve artikel ini?')) {
                fetch('api/approve_artikel.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({id_artikel: id})
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) location.reload();
                });
            }
        }
        
        function showRejectModal(id) {
            currentArtikelId = id;
            document.getElementById('rejectModal').style.display = 'flex';
        }
        
        function closeModal() {
            document.getElementById('rejectModal').style.display = 'none';
            document.getElementById('rejectionReason').value = '';
        }
        
        function rejectArtikel() {
            const reason = document.getElementById('rejectionReason').value;
            if (!reason) {
                alert('Harap masukkan alasan penolakan');
                return;
            }
            
            fetch('api/reject_artikel.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id_artikel: currentArtikelId, reason: reason})
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if (data.success) location.reload();
            });
        }
    </script>
</body>
</html>
