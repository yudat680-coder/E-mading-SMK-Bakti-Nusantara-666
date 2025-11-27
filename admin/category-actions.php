<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Akses ditolak']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'add':
        $nama_kategori = trim($_POST['nama_kategori'] ?? '');
        $icon = $_POST['icon'] ?? 'zmdi-tag';
        $color = $_POST['color'] ?? 'cl12';
        
        if (empty($nama_kategori)) {
            echo json_encode(['success' => false, 'message' => 'Nama kategori tidak boleh kosong']);
            exit;
        }
        
        try {
            // Cek duplikasi
            $check = $pdo->prepare("SELECT id_kategori FROM kategori WHERE nama_kategori = ?");
            $check->execute([$nama_kategori]);
            if ($check->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Kategori sudah ada']);
                exit;
            }
            
            $stmt = $pdo->prepare("INSERT INTO kategori (nama_kategori, icon, color) VALUES (?, ?, ?)");
            $stmt->execute([$nama_kategori, $icon, $color]);
            
            echo json_encode(['success' => true, 'message' => 'Kategori berhasil ditambahkan']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Gagal menambah kategori: ' . $e->getMessage()]);
        }
        break;
        
    case 'edit':
        $id_kategori = $_POST['id_kategori'] ?? '';
        $nama_kategori = trim($_POST['nama_kategori'] ?? '');
        $icon = $_POST['icon'] ?? 'zmdi-tag';
        $color = $_POST['color'] ?? 'cl12';
        
        if (empty($id_kategori) || empty($nama_kategori)) {
            echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
            exit;
        }
        
        try {
            // Cek duplikasi (kecuali untuk kategori yang sedang diedit)
            $check = $pdo->prepare("SELECT id_kategori FROM kategori WHERE nama_kategori = ? AND id_kategori != ?");
            $check->execute([$nama_kategori, $id_kategori]);
            if ($check->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Nama kategori sudah digunakan']);
                exit;
            }
            
            $stmt = $pdo->prepare("UPDATE kategori SET nama_kategori = ?, icon = ?, color = ? WHERE id_kategori = ?");
            $stmt->execute([$nama_kategori, $icon, $color, $id_kategori]);
            
            echo json_encode(['success' => true, 'message' => 'Kategori berhasil diupdate']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Gagal update kategori: ' . $e->getMessage()]);
        }
        break;
        
    case 'delete':
        $id_kategori = $_POST['id_kategori'] ?? '';
        
        if (empty($id_kategori)) {
            echo json_encode(['success' => false, 'message' => 'ID kategori tidak valid']);
            exit;
        }
        
        try {
            // Cek apakah kategori memiliki artikel
            $check = $pdo->prepare("SELECT COUNT(*) as count FROM artikel WHERE id_kategori = ?");
            $check->execute([$id_kategori]);
            $result = $check->fetch();
            
            if ($result['count'] > 0) {
                echo json_encode(['success' => false, 'message' => 'Kategori tidak dapat dihapus karena masih memiliki artikel']);
                exit;
            }
            
            $stmt = $pdo->prepare("DELETE FROM kategori WHERE id_kategori = ?");
            $stmt->execute([$id_kategori]);
            
            echo json_encode(['success' => true, 'message' => 'Kategori berhasil dihapus']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Gagal hapus kategori: ' . $e->getMessage()]);
        }
        break;
        
    case 'get':
        $id_kategori = $_GET['id'] ?? '';
        
        if (empty($id_kategori)) {
            echo json_encode(['success' => false, 'message' => 'ID kategori tidak valid']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("
                SELECT k.*, COUNT(a.id_artikel) as total_articles,
                       GROUP_CONCAT(a.judul SEPARATOR '|') as article_titles
                FROM kategori k 
                LEFT JOIN artikel a ON k.id_kategori = a.id_kategori 
                WHERE k.id_kategori = ?
                GROUP BY k.id_kategori
            ");
            $stmt->execute([$id_kategori]);
            $category = $stmt->fetch();
            
            if ($category) {
                echo json_encode(['success' => true, 'data' => $category]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Kategori tidak ditemukan']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Gagal mengambil data: ' . $e->getMessage()]);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Aksi tidak valid']);
        break;
}
?>