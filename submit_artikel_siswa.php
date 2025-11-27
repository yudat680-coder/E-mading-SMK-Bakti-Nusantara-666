<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $db = new Database();
    $conn = $db->getConnection();
    
    $judul = $_POST['judul'];
    $konten = $_POST['konten'];
    $id_kategori = $_POST['id_kategori'];
    $gambar = null;
    
    // Upload gambar jika ada
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "uploads/";
        $gambar = $target_dir . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);
    }
    
    // Insert artikel dengan status pending
    $query = "INSERT INTO artikel (judul, konten, gambar, status, id_user, id_kategori) VALUES (?, ?, ?, 'pending', ?, ?)";
    $stmt = $conn->prepare($query);
    
    if ($stmt->execute([$judul, $konten, $gambar, $_SESSION['user_id'], $id_kategori])) {
        $_SESSION['message'] = 'Artikel berhasil dikirim dan menunggu persetujuan guru.';
        header('Location: dashboard_siswa.php');
    } else {
        $_SESSION['error'] = 'Gagal mengirim artikel.';
    }
}
?>
