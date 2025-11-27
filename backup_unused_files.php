<?php
/**
 * Script Backup File Tidak Terpakai
 * Memindahkan file yang sudah tidak digunakan ke folder backup
 */

$backup_dir = __DIR__ . '/BACKUP_UNUSED_FILES_' . date('Y-m-d_His');

// Daftar file yang akan di-backup
$files_to_backup = [
    // Testing files
    'test_admin_actions.php',
    'test_ajax.php',
    'test_connection.php',
    'test_final.html',
    'test_jquery.php',
    'test_kegiatan_final.php',
    'test_kegiatan_simple.php',
    'test_like_ajax.php',
    'test_like_comment.php',
    'test_like_comment_fix.php',
    'test_like_comment_simple.php',
    'test_like_direct.php',
    'test_notification_step.php',
    'test_upload.php',
    'artikel-test.php',
    'server_test.php',
    'test-detail.php',
    'test-icons.html',
    'simple_test_approve.php',
    
    // Debug files
    'debug_ajax.php',
    'debug_beranda.php',
    'debug_blog_detail.php',
    'debug_database.php',
    'debug_detail.php',
    'debug_foto.php',
    'debug_kegiatan.php',
    'debug_like_comment.php',
    'debug_notifications.php',
    
    // Fix files
    'fix_all.php',
    'fix_all_dashboard_files.php',
    'fix_all_status.php',
    'fix_artikel_status.php',
    'fix_dashboard_images.php',
    'fix_database_structure.php',
    'fix_foto_column.sql',
    'fix_gambar_path.php',
    'fix_image_paths.php',
    'fix_kategori_icons.php',
    'fix_like_comment.php',
    'fix_like_comment_feature.php',
    'fix_notifications_table.sql',
    'fix_upload_issue.php',
    
    // Check files
    'check_all_pages.php',
    'check_artikel_columns.php',
    'check_artikel_table.php',
    'check_images.php',
    'check_kegiatan_images.php',
    'check_pending_articles.php',
    'check_table_structure.php',
    'quick_notif_check.php',
    
    // Old template files
    'blog-detail-01.php',
    'blog-detail-02.php',
    'blog-detail-simple.php',
    
    // Utility files
    'add_avatar_column.php',
    'add_gambar_column.php',
    'add_images_to_articles.php',
    'add_more_opini.php',
    'add_opini_data.php',
    'add_prestasi_data.php',
    'add_sample_informasi.php',
    'add_views_column.php',
    'admin_upload_guide.php',
    'complete_image_replacement.php',
    'copy_sample_images.php',
    'replace_images_with_logo.php',
    'setup_database.php',
    'status_perbaikan.php',
    'status_prestasi.php',
    'verify_images.php',
    'update_add_avatar.sql',
    'update_admin_theme.php',
    'update_kategori_table.sql',
];

// Buat folder backup
if (!file_exists($backup_dir)) {
    mkdir($backup_dir, 0777, true);
    echo "✓ Folder backup dibuat: $backup_dir\n\n";
}

$moved = 0;
$not_found = 0;
$errors = 0;

echo "=== MEMULAI BACKUP FILE ===\n\n";

foreach ($files_to_backup as $file) {
    $source = __DIR__ . '/' . $file;
    $destination = $backup_dir . '/' . $file;
    
    if (file_exists($source)) {
        if (rename($source, $destination)) {
            echo "✓ Dipindahkan: $file\n";
            $moved++;
        } else {
            echo "✗ Gagal memindahkan: $file\n";
            $errors++;
        }
    } else {
        echo "- Tidak ditemukan: $file\n";
        $not_found++;
    }
}

echo "\n=== BACKUP SELESAI ===\n";
echo "Total dipindahkan: $moved file\n";
echo "Tidak ditemukan: $not_found file\n";
echo "Error: $errors file\n";
echo "\nLokasi backup: $backup_dir\n";
echo "\nCatatan: Jika semua berjalan lancar, Anda bisa menghapus folder backup setelah memastikan aplikasi berjalan normal.\n";
