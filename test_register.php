<?php
// Test file untuk debug registrasi
echo "<h2>Test Form Registrasi</h2>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h3>Data yang diterima:</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    // Cek field yang kosong
    $fields = ['nama', 'username', 'email', 'role', 'password', 'confirm_password'];
    $empty_fields = [];
    
    foreach ($fields as $field) {
        $value = trim($_POST[$field] ?? '');
        echo "<p><strong>$field:</strong> ";
        if (empty($value)) {
            echo "<span style='color: red;'>KOSONG</span>";
            $empty_fields[] = $field;
        } else {
            echo "<span style='color: green;'>$value</span>";
        }
        echo "</p>";
    }
    
    echo "<p><strong>agree_terms:</strong> " . (isset($_POST['agree_terms']) ? 'YES' : 'NO') . "</p>";
    
    if (!empty($empty_fields)) {
        echo "<p style='color: red;'><strong>Field kosong:</strong> " . implode(', ', $empty_fields) . "</p>";
    } else {
        echo "<p style='color: green;'><strong>Semua field terisi!</strong></p>";
    }
} else {
?>
<form method="POST" action="">
    <p><label>Nama: <input type="text" name="nama" required></label></p>
    <p><label>Username: <input type="text" name="username" required></label></p>
    <p><label>Email: <input type="email" name="email" required></label></p>
    <p><label>Role: 
        <select name="role" required>
            <option value="siswa">Siswa</option>
            <option value="guru">Guru</option>
        </select>
    </label></p>
    <p><label>Password: <input type="password" name="password" required></label></p>
    <p><label>Konfirmasi Password: <input type="password" name="confirm_password" required></label></p>
    <p><label><input type="checkbox" name="agree_terms" required> Setuju syarat</label></p>
    <p><input type="submit" value="Test Submit"></p>
</form>
<?php } ?>