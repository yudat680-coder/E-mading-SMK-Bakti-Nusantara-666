<?php
session_start();

echo "<h3>Debug Session Information</h3>";
echo "<p><strong>Session Status:</strong> " . (session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive') . "</p>";
echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";

echo "<h4>Session Data:</h4>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

if (isset($_SESSION['user_id'])) {
    echo "<p style='color: green;'>✅ User ID: " . $_SESSION['user_id'] . "</p>";
} else {
    echo "<p style='color: red;'>❌ User ID tidak ditemukan</p>";
}

if (isset($_SESSION['user_role'])) {
    echo "<p style='color: green;'>✅ User Role: " . $_SESSION['user_role'] . "</p>";
} else {
    echo "<p style='color: red;'>❌ User Role tidak ditemukan</p>";
}

if (isset($_SESSION['logged_in'])) {
    echo "<p style='color: green;'>✅ Logged In: " . ($_SESSION['logged_in'] ? 'Yes' : 'No') . "</p>";
} else {
    echo "<p style='color: red;'>❌ Logged In status tidak ditemukan</p>";
}

// Test database connection
try {
    require_once 'config/database.php';
    echo "<p style='color: green;'>✅ Database connection successful</p>";
    
    if (isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("SELECT nama, role FROM users WHERE id_user = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        if ($user) {
            echo "<p style='color: green;'>✅ User found in database: " . $user['nama'] . " (" . $user['role'] . ")</p>";
        } else {
            echo "<p style='color: red;'>❌ User not found in database</p>";
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='login.php'>Login</a> | <a href='logout.php'>Logout</a> | <a href='index.php'>Home</a></p>";
?>