<?php
// File ini tidak digunakan lagi
// Profile sekarang ada di masing-masing folder role:
// - admin/profile.php
// - guru/profile.php  
// - siswa/profile.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Redirect to role-specific profile page
$role = $_SESSION['user_role'];
header("Location: $role/profile.php");
exit;
?>