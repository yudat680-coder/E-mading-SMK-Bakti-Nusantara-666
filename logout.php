<?php
session_start();
require_once 'config/database.php';

// Log aktivitas logout
if (isset($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare("INSERT INTO log_aktivitas (id_user, aksi) VALUES (?, 'Logout')");
        $stmt->execute([$_SESSION['user_id']]);
    } catch(PDOException $e) {
        // Silent fail for logging
    }
}

// Destroy session
session_destroy();

// Redirect to home
header('Location: index.php?message=Anda telah logout');
exit;
?>