<?php
if (!isset($user)) {
    $user_stmt = $pdo->prepare("SELECT nama, avatar FROM users WHERE id_user = ?");
    $user_stmt->execute([$_SESSION['user_id']]);
    $user = $user_stmt->fetch();
}
?>
<div class="header">
    <button class="mobile-toggle d-md-none" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    <div class="header-title"><?php echo isset($page_title) ? $page_title : 'Admin Panel'; ?></div>
    <div class="dropdown">
        <a class="d-flex align-items-center text-decoration-none" href="#" role="button" data-bs-toggle="dropdown">
            <?php if (!empty($user['avatar']) && file_exists('../uploads/'.$user['avatar'])): ?>
                <img src="../uploads/<?php echo htmlspecialchars($user['avatar']); ?>" alt="Avatar" width="32" height="32" class="rounded-circle me-2">
            <?php else: ?>
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white me-2" style="width: 32px; height: 32px; font-size: 14px;">
                    <?php echo strtoupper(substr($user['nama'], 0, 1)); ?>
                </div>
            <?php endif; ?>
            <span class="text-dark"><?php echo htmlspecialchars($user['nama']); ?></span>
            <i class="fas fa-chevron-down ms-2 text-muted"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i>Profil</a></li>
            <li><a class="dropdown-item" href="../index.php"><i class="fas fa-home me-2"></i>Website</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
        </ul>
    </div>
</div>
