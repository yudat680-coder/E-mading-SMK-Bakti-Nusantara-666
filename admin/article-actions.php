<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {
    case 'add':
        $judul = trim($_POST['judul']);
        $konten = trim($_POST['isi']);
        $id_kategori = $_POST['id_kategori'];
        $status = $_POST['status'] ?? 'draft';
        $id_user = $_SESSION['user_id'];
        $gambar = '';
        
        if(empty($judul) || empty($konten)) {
            echo json_encode(['success' => false, 'message' => 'Judul dan isi artikel tidak boleh kosong']);
            exit;
        }
        
        // Handle image upload
        if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/';
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $maxSize = 2 * 1024 * 1024; // 2MB
            
            $fileType = $_FILES['gambar']['type'];
            $fileSize = $_FILES['gambar']['size'];
            
            if(!in_array($fileType, $allowedTypes)) {
                echo json_encode(['success' => false, 'message' => 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF']);
                exit;
            }
            
            if($fileSize > $maxSize) {
                echo json_encode(['success' => false, 'message' => 'Ukuran file terlalu besar. Maksimal 2MB']);
                exit;
            }
            
            $extension = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $filename = 'article_' . time() . '_' . rand(1000, 9999) . '.' . $extension;
            $uploadPath = $uploadDir . $filename;
            
            if(move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadPath)) {
                $gambar = $filename;
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal mengupload gambar']);
                exit;
            }
        }
        
        try {
            $stmt = $pdo->prepare("INSERT INTO artikel (judul, konten, gambar, id_user, id_kategori, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$judul, $konten, $gambar, $id_user, $id_kategori, $status]);
            echo json_encode(['success' => true, 'message' => 'Artikel berhasil ditambahkan']);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;
        
    case 'edit':
        $id = $_POST['id_artikel'];
        $judul = trim($_POST['judul']);
        $konten = trim($_POST['isi']);
        $id_kategori = $_POST['id_kategori'];
        $status = $_POST['status'];
        
        if(empty($judul) || empty($konten)) {
            echo json_encode(['success' => false, 'message' => 'Judul dan isi artikel tidak boleh kosong']);
            exit;
        }
        
        // Get current article data
        $currentStmt = $pdo->prepare("SELECT gambar FROM artikel WHERE id_artikel = ?");
        $currentStmt->execute([$id]);
        $currentArticle = $currentStmt->fetch();
        $gambar = $currentArticle['gambar'];
        
        // Handle image upload if new image is provided
        if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/';
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $maxSize = 2 * 1024 * 1024; // 2MB
            
            $fileType = $_FILES['gambar']['type'];
            $fileSize = $_FILES['gambar']['size'];
            
            if(!in_array($fileType, $allowedTypes)) {
                echo json_encode(['success' => false, 'message' => 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF']);
                exit;
            }
            
            if($fileSize > $maxSize) {
                echo json_encode(['success' => false, 'message' => 'Ukuran file terlalu besar. Maksimal 2MB']);
                exit;
            }
            
            // Delete old image if exists
            if($gambar && file_exists($uploadDir . $gambar)) {
                unlink($uploadDir . $gambar);
            }
            
            $extension = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $filename = 'article_' . time() . '_' . rand(1000, 9999) . '.' . $extension;
            $uploadPath = $uploadDir . $filename;
            
            if(move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadPath)) {
                $gambar = $filename;
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal mengupload gambar']);
                exit;
            }
        }
        
        try {
            $stmt = $pdo->prepare("UPDATE artikel SET judul = ?, konten = ?, gambar = ?, id_kategori = ?, status = ? WHERE id_artikel = ?");
            $stmt->execute([$judul, $konten, $gambar, $id_kategori, $status, $id]);
            echo json_encode(['success' => true, 'message' => 'Artikel berhasil diupdate']);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;
        
    case 'delete':
        $id = $_POST['id_artikel'] ?? $_GET['id'];
        
        try {
            $pdo->beginTransaction();
            
            // Get image filename before deleting
            $stmt = $pdo->prepare("SELECT gambar FROM artikel WHERE id_artikel = ?");
            $stmt->execute([$id]);
            $article = $stmt->fetch();
            
            // Delete related data first (foreign key constraints)
            $pdo->prepare("DELETE FROM notifications WHERE id_artikel = ?")->execute([$id]);
            $pdo->prepare("DELETE FROM komentar WHERE id_artikel = ?")->execute([$id]);
            $pdo->prepare("DELETE FROM likes WHERE id_artikel = ?")->execute([$id]);
            
            // Delete the article
            $stmt = $pdo->prepare("DELETE FROM artikel WHERE id_artikel = ?");
            $stmt->execute([$id]);
            
            $pdo->commit();
            
            // Delete image file if exists
            if($article && $article['gambar'] && file_exists('../uploads/' . $article['gambar'])) {
                unlink('../uploads/' . $article['gambar']);
            }
            
            echo json_encode(['success' => true, 'message' => 'Artikel berhasil dihapus']);
        } catch(PDOException $e) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;
        
    case 'get':
        $id = $_GET['id'];
        try {
            $stmt = $pdo->prepare("
                SELECT a.*, u.nama as penulis, k.nama_kategori,
                       (SELECT COUNT(*) FROM likes WHERE id_artikel = a.id_artikel) as total_likes,
                       (SELECT COUNT(*) FROM komentar WHERE id_artikel = a.id_artikel) as total_comments
                FROM artikel a 
                JOIN users u ON a.id_user = u.id_user
                JOIN kategori k ON a.id_kategori = k.id_kategori
                WHERE a.id_artikel = ?
            ");
            $stmt->execute([$id]);
            $article = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($article) {
                echo json_encode(['success' => true, 'data' => $article]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Artikel tidak ditemukan']);
            }
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;
        
    case 'approve':
        $id = $_POST['id_artikel'];
        try {
            // Update status artikel
            $stmt = $pdo->prepare("UPDATE artikel SET status = 'publish' WHERE id_artikel = ?");
            $stmt->execute([$id]);
            
            // Ambil data artikel dan penulis
            $articleStmt = $pdo->prepare("SELECT a.judul, a.id_user, u.nama FROM artikel a JOIN users u ON a.id_user = u.id_user WHERE a.id_artikel = ?");
            $articleStmt->execute([$id]);
            $article = $articleStmt->fetch();
            
            // Kirim notifikasi ke penulis
            if($article) {
                $notifStmt = $pdo->prepare("INSERT INTO notifications (id_user, id_artikel, type, title, message) VALUES (?, ?, 'article_approved', ?, ?)");
                $title = 'Artikel Disetujui!';
                $message = 'Artikel Anda "' . $article['judul'] . '" telah disetujui dan dipublish oleh admin.';
                $notifStmt->execute([$article['id_user'], $id, $title, $message]);
            }
            
            echo json_encode(['success' => true, 'message' => 'Artikel berhasil diapprove dan dipublish']);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;
        
    case 'reject':
        $id = $_POST['id_artikel'];
        $reason = $_POST['reason'] ?? '';
        try {
            // Update status artikel
            $stmt = $pdo->prepare("UPDATE artikel SET status = 'rejected' WHERE id_artikel = ?");
            $stmt->execute([$id]);
            
            // Ambil data artikel dan penulis
            $articleStmt = $pdo->prepare("SELECT a.judul, a.id_user, u.nama FROM artikel a JOIN users u ON a.id_user = u.id_user WHERE a.id_artikel = ?");
            $articleStmt->execute([$id]);
            $article = $articleStmt->fetch();
            
            // Kirim notifikasi ke penulis
            if($article) {
                $notifStmt = $pdo->prepare("INSERT INTO notifications (id_user, id_artikel, type, title, message) VALUES (?, ?, 'article_rejected', ?, ?)");
                $title = 'Artikel Ditolak';
                $message = 'Artikel Anda "' . $article['judul'] . '" ditolak oleh admin.' . ($reason ? ' Alasan: ' . $reason : '');
                $notifStmt->execute([$article['id_user'], $id, $title, $message]);
            }
            
            echo json_encode(['success' => true, 'message' => 'Artikel berhasil ditolak']);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
