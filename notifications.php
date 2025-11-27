<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';

if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil notifikasi user
$notifications = $pdo->prepare("
    SELECT n.*, a.judul as artikel_judul 
    FROM notifications n 
    LEFT JOIN artikel a ON n.id_artikel = a.id_artikel 
    WHERE n.id_user = ? 
    ORDER BY n.created_at DESC
");
$notifications->execute([$user_id]);
$notifs = $notifications->fetchAll();

// Mark as read jika ada parameter
if(isset($_GET['mark_read']) && $_GET['mark_read'] == 'all') {
    $markRead = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id_user = ?");
    $markRead->execute([$user_id]);
    header('Location: notifications.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - E-Mading Digital</title>
    <link rel="stylesheet" href="HTML5_Blank_Demo_Template/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="HTML5_Blank_Demo_Template/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="HTML5_Blank_Demo_Template/css/main.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .notification-container {
            background: #f8fafc;
            min-height: 100vh;
            padding: 2rem 0;
        }
        .notification-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
        }
        .notification-header {
            background: #2563eb;
            color: white;
            border-radius: 8px 8px 0 0;
            padding: 1.5rem;
        }
        .notification-item {
            background: white;
            border-radius: 6px;
            margin-bottom: 1rem;
            padding: 1.25rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid #e5e7eb;
            transition: box-shadow 0.2s ease;
        }
        .notification-item:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .notification-item.unread {
            border-left: 4px solid #2563eb;
            background: #f8faff;
        }
        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            margin-right: 1rem;
        }
        .notification-icon.approved {
            background: #10b981;
            color: white;
        }
        .notification-icon.rejected {
            background: #ef4444;
            color: white;
        }
        .notification-icon.info {
            background: #2563eb;
            color: white;
        }
        .notification-content {
            flex: 1;
        }
        .notification-title {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.5rem;
            color: #1f2937;
        }
        .notification-message {
            color: #6b7280;
            line-height: 1.5;
            margin-bottom: 0.75rem;
        }
        .notification-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.875rem;
            color: #9ca3af;
        }
        .notification-badge {
            background: #2563eb;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .notification-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }
        .notification-link:hover {
            color: #1d4ed8;
            text-decoration: none;
        }
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: #6b7280;
        }
        .empty-state i {
            font-size: 3rem;
            color: #d1d5db;
            margin-bottom: 1rem;
        }
        .mark-read-btn {
            background: #2563eb;
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            font-weight: 500;
            transition: background-color 0.2s ease;
        }
        .mark-read-btn:hover {
            background: #1d4ed8;
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'partials/header.php'; ?>
    
    <div class="notification-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <div class="notification-card">
                        <div class="notification-header d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="fa fa-bell mr-2"></i> Notifikasi Anda
                            </h4>
                            <?php if(count($notifs) > 0): ?>
                            <a href="?mark_read=all" class="mark-read-btn">
                                <i class="fa fa-check mr-1"></i> Tandai Semua Dibaca
                            </a>
                            <?php endif; ?>
                        </div>
                        <div class="p-4">
                            <?php if(empty($notifs)): ?>
                            <div class="empty-state">
                                <i class="fa fa-bell-slash"></i>
                                <h5 class="mt-3 mb-2">Belum ada notifikasi</h5>
                                <p>Notifikasi akan muncul ketika artikel Anda disetujui atau ditolak oleh admin</p>
                            </div>
                            <?php else: ?>
                            <?php foreach($notifs as $notif): ?>
                            <div class="notification-item <?php echo !$notif['is_read'] ? 'unread' : ''; ?>">
                                <div class="d-flex">
                                    <div class="notification-icon <?php 
                                        echo $notif['type'] == 'article_approved' ? 'approved' : 
                                             ($notif['type'] == 'article_rejected' ? 'rejected' : 'info'); 
                                    ?>">
                                        <?php if($notif['type'] == 'article_approved'): ?>
                                        <i class="fa fa-check"></i>
                                        <?php elseif($notif['type'] == 'article_rejected'): ?>
                                        <i class="fa fa-times"></i>
                                        <?php else: ?>
                                        <i class="fa fa-info"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="notification-content">
                                        <div class="notification-title">
                                            <?php echo htmlspecialchars($notif['title']); ?>
                                            <?php if(!$notif['is_read']): ?>
                                            <span class="notification-badge ml-2">Baru</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="notification-message">
                                            <?php echo htmlspecialchars($notif['message']); ?>
                                        </div>
                                        <div class="notification-meta">
                                            <span>
                                                <i class="fa fa-clock mr-1"></i>
                                                <?php echo date('d M Y, H:i', strtotime($notif['created_at'])); ?>
                                            </span>
                                            <?php if($notif['id_artikel']): ?>
                                            <a href="blog-detail.php?id=<?php echo $notif['id_artikel']; ?>" class="notification-link">
                                                <i class="fa fa-external-link mr-1"></i> Lihat Artikel
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'partials/footer.php'; ?>
    
    <script src="HTML5_Blank_Demo_Template/vendor/jquery/jquery-3.2.1.min.js"></script>
    <script src="HTML5_Blank_Demo_Template/vendor/bootstrap/js/popper.js"></script>
    <script src="HTML5_Blank_Demo_Template/vendor/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>