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
        $nama = trim($_POST['nama']);
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $role = $_POST['role'];
        $email = trim($_POST['email']);
        
        if(empty($nama) || empty($username) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Nama, username, dan password tidak boleh kosong']);
            exit;
        }
        
        // Check if username exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if($stmt->fetchColumn() > 0) {
            echo json_encode(['success' => false, 'message' => 'Username sudah digunakan']);
            exit;
        }
        
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama, username, password, role, email) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nama, $username, $hashedPassword, $role, $email]);
            echo json_encode(['success' => true, 'message' => 'User berhasil ditambahkan']);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;
        
    case 'edit':
        $id = $_POST['id_user'];
        $nama = trim($_POST['nama']);
        $username = trim($_POST['username']);
        $role = $_POST['role'];
        $email = trim($_POST['email']);
        $password = $_POST['password'] ?? '';
        
        if(empty($nama) || empty($username)) {
            echo json_encode(['success' => false, 'message' => 'Nama dan username tidak boleh kosong']);
            exit;
        }
        
        // Check if username exists for other users
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? AND id_user != ?");
        $stmt->execute([$username, $id]);
        if($stmt->fetchColumn() > 0) {
            echo json_encode(['success' => false, 'message' => 'Username sudah digunakan']);
            exit;
        }
        
        try {
            if(!empty($password)) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET nama = ?, username = ?, password = ?, role = ?, email = ? WHERE id_user = ?");
                $stmt->execute([$nama, $username, $hashedPassword, $role, $email, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET nama = ?, username = ?, role = ?, email = ? WHERE id_user = ?");
                $stmt->execute([$nama, $username, $role, $email, $id]);
            }
            echo json_encode(['success' => true, 'message' => 'User berhasil diupdate']);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;
        
    case 'delete':
        $id = $_POST['id_user'] ?? $_GET['id'];
        
        if($id == $_SESSION['user_id']) {
            echo json_encode(['success' => false, 'message' => 'Tidak dapat menghapus akun sendiri']);
            exit;
        }
        
        try {
            // Check if user has articles
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM artikel WHERE id_user = ?");
            $stmt->execute([$id]);
            $count = $stmt->fetchColumn();
            
            if($count > 0) {
                echo json_encode(['success' => false, 'message' => 'User tidak dapat dihapus karena masih memiliki artikel']);
                exit;
            }
            
            $stmt = $pdo->prepare("DELETE FROM users WHERE id_user = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'User berhasil dihapus']);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;
        
    case 'get':
        $id = $_GET['id'];
        try {
            $stmt = $pdo->prepare("
                SELECT u.*, COUNT(a.id_artikel) as total_articles
                FROM users u 
                LEFT JOIN artikel a ON u.id_user = a.id_user 
                WHERE u.id_user = ?
                GROUP BY u.id_user
            ");
            $stmt->execute([$id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($user) {
                echo json_encode(['success' => true, 'data' => $user]);
            } else {
                echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
            }
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
