<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (file_exists('config/database.php')) {
    require_once 'config/database.php';
} elseif (file_exists('../config/database.php')) {
    require_once '../config/database.php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<title>BakNews - Portal Berita SMK Bakti Nusantara</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="assets/images/logoikon/baknews.png"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/fontawesome-5.0.8/css/fontawesome-all.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.min.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="css/main.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/icon-fix.css">
	<style>
		.topbar {
			background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%) !important;
		}
		.topbar .left-topbar-item {
			color: white !important;
		}
		.topbar .left-topbar-item:hover {
			color: #E3F2FD !important;
		}
		.bg11 {
			background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%) !important;
		}
		.bg3 {
			background: #2C5282 !important;
		}
		.has-submenu {
			position: relative;
		}
		.has-submenu .sub-menu {
			display: none;
			position: absolute;
			top: 100%;
			left: 0;
			background: white;
			min-width: 200px;
			box-shadow: 0 2px 10px rgba(0,0,0,0.1);
			z-index: 1000;
			padding: 10px 0;
		}
		.has-submenu:hover .sub-menu {
			display: block;
		}
		.has-submenu .sub-menu li {
			list-style: none;
		}
		.has-submenu .sub-menu li a {
			display: block;
			padding: 10px 20px;
			color: #333;
			text-decoration: none;
		}
		.has-submenu .sub-menu li a:hover {
			background: #f5f5f5;
		}
	</style>
</head>
<body class="animsition">
	
	<!-- Header -->
	<header>
		<!-- Header desktop -->
		<div class="container-menu-desktop">
			<div class="topbar">
				<div class="content-topbar container h-100">
					<div class="left-topbar">
						<span class="left-topbar-item flex-wr-s-c">
							<span>
							Selamat Datang di BakNews - Portal Berita SMK Bakti Nusantara
							</span>
						</span>

						<a href="about.php" class="left-topbar-item">
							Tentang
						</a>

						<a href="contact.php" class="left-topbar-item">
							Kontak
						</a>

						<?php if(isset($_SESSION['user_id'])): ?>
							<a href="<?php echo $_SESSION['user_role']; ?>/dashboard.php" class="left-topbar-item">
								Dashboard
							</a>
							<a href="logout.php" class="left-topbar-item">
								Logout
							</a>
						<?php else: ?>
							<a href="login.php" class="left-topbar-item">
								Login
							</a>
							<a href="register.php" class="left-topbar-item">
								Daftar
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<!-- Header Mobile -->
			<div class="wrap-header-mobile">		
				<!-- Logo moblie -->		
				<div class="logo-mobile">
					<a href="index.php"><img src="assets/images/logoikon/baknews.png" alt="BakNews"></a>
				</div>

				<!-- Button show menu -->
				<div class="btn-show-menu-mobile hamburger hamburger--squeeze m-r--8">
					<span class="hamburger-box">
						<span class="hamburger-inner"></span>
					</span>
				</div>
			</div>
					
			<!-- Menu Mobile -->
			<div class="menu-mobile">
				<ul class="topbar-mobile">
					<li class="left-topbar">
						<span class="left-topbar-item flex-wr-s-c">
							<span>
								BakNews - Portal Berita SMK Bakti Nusantara
							</span>
						</span>
					</li>

					<li class="left-topbar">
						<a href="about.php" class="left-topbar-item">
							Tentang
						</a>

						<a href="contact.php" class="left-topbar-item">
							Kontak
						</a>

						<?php if(isset($_SESSION['user_id'])): ?>
							<a href="<?php echo $_SESSION['user_role']; ?>/dashboard.php" class="left-topbar-item">
								Dashboard
							</a>
							<a href="logout.php" class="left-topbar-item">
								Logout
							</a>
						<?php else: ?>
							<a href="login.php" class="left-topbar-item">
								Login
							</a>
							<a href="register.php" class="left-topbar-item">
								Daftar
							</a>
						<?php endif; ?>
					</li>

					<li class="right-topbar">
						<a href="#">
							<span class="fab fa-facebook-f"></span>
						</a>

						<a href="#">
							<span class="fab fa-twitter"></span>
						</a>

						<a href="#">
							<span class="fab fa-instagram"></span>
						</a>

						<a href="#">
							<span class="fab fa-youtube"></span>
						</a>
					</li>
				</ul>

				<ul class="main-menu-m">
					<li class="main-menu-active">
						<a href="index.php">Beranda</a>
					</li>

					<li>
						<a href="prestasi.php">Prestasi</a>
					</li>

					<li>
						<a href="kegiatan.php">Kegiatan</a>
					</li>

					<li>
						<a href="opini.php">Opini</a>
					</li>

					<li>
						<a href="informasi.php">Informasi</a>
					</li>



					<?php if(isset($_SESSION['user_id'])): ?>
					<li>
						<a href="create-article.php">Buat Artikel</a>
					</li>
					<?php endif; ?>
				</ul>
			</div>
			
			<!-- Logo dan Banner -->
			<div class="wrap-logo container">
				<!-- Logo desktop -->		
                <div class="logo">
                    <a href="index.php">
						<img src="assets/images/logoikon/baknews.png" alt="BakNews">
							<h1 style="display: inline-block; margin-left: 15px; color: #87CEEB; font-size: 24px; font-weight: bold;">BAKNEWS</h1>
						<p style="margin-left: 15px; color: #666; font-size: 14px; margin-bottom: 0;">Portal Berita SMK Bakti Nusantara</p>
					</a>
                </div>	

				<!-- Banner -->
				<div class="banner-header">
					<!-- Banner space - bisa diisi dengan banner sekolah -->
				</div>
			</div>	
			
			<!-- Menu Navigasi Utama -->
			<div class="wrap-main-nav">
				<div class="main-nav">
					<!-- Menu desktop -->
					<nav class="menu-desktop">
						<a class="logo-stick" href="index.php">
							<img src="assets/images/logoikon/baknews.png" alt="BakNews">
						</a>

						<ul class="main-menu">
							<li class="main-menu-active">
								<a href="index.php">Beranda</a>
							</li>

							<li>
								<a href="prestasi.php">
									<i class="zmdi zmdi-trophy m-r-5"></i>Prestasi
								</a>
							</li>

							<li>
								<a href="kegiatan.php">
									<i class="zmdi zmdi-calendar-note m-r-5"></i>Kegiatan
								</a>
							</li>

							<li>
								<a href="opini.php">
									<i class="zmdi zmdi-edit m-r-5"></i>Opini
								</a>
							</li>

							<li>
								<a href="informasi.php">
									<i class="zmdi zmdi-info-outline m-r-5"></i>Informasi
								</a>
							</li>



							<?php if(isset($_SESSION['user_id'])): ?>
							<?php
							// Get user avatar
							try {
								$check_column = $pdo->query("SHOW COLUMNS FROM users LIKE 'avatar'");
								if ($check_column->rowCount() > 0) {
									$userStmt = $pdo->prepare("SELECT avatar, nama FROM users WHERE id_user = ?");
								} else {
									$userStmt = $pdo->prepare("SELECT nama FROM users WHERE id_user = ?");
								}
								$userStmt->execute([$_SESSION['user_id']]);
								$userData = $userStmt->fetch();
							} catch (Exception $e) {
								$userStmt = $pdo->prepare("SELECT nama FROM users WHERE id_user = ?");
								$userStmt->execute([$_SESSION['user_id']]);
								$userData = $userStmt->fetch();
							}
							?>
							<li class="has-submenu">
								<a href="#" style="display: flex; align-items: center; cursor: pointer;">
									<?php if (isset($userData['avatar']) && $userData['avatar']): ?>
									<img src="uploads/<?php echo $userData['avatar']; ?>" class="rounded-circle m-r-5" width="24" height="24" style="object-fit: cover;">
									<?php else: ?>
									<div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white m-r-5" style="width: 24px; height: 24px; font-size: 12px;">
										<?php echo strtoupper(substr($userData['nama'], 0, 1)); ?>
									</div>
									<?php endif; ?>
									Akun Saya
								</a>
								<ul class="sub-menu">
									<li><a href="<?php echo $_SESSION['user_role']; ?>/dashboard.php">Dashboard</a></li>
									<li><a href="<?php echo $_SESSION['user_role']; ?>/my-articles.php">Artikel Saya</a></li>
									<li><a href="<?php echo $_SESSION['user_role']; ?>/create-article.php">Buat Artikel Baru</a></li>
									<li>
										<a href="notifications.php">
											<i class="zmdi zmdi-notifications m-r-5"></i>Notifikasi
											<?php
											// Hitung notifikasi belum dibaca
											if(isset($pdo)) {
												$unreadStmt = $pdo->prepare("SELECT COUNT(*) as unread FROM notifications WHERE id_user = ? AND is_read = 0");
												$unreadStmt->execute([$_SESSION['user_id']]);
												$unread = $unreadStmt->fetch()['unread'];
												if($unread > 0) echo '<span class="badge badge-danger badge-sm ml-1">' . $unread . '</span>';
											}
											?>
										</a>
									</li>
									<li><a href="<?php echo $_SESSION['user_role']; ?>/profile.php">Profil Saya</a></li>
									<li><a href="logout.php">Logout</a></li>
								</ul>
							</li>
							<?php endif; ?>

							<li>
								<a href="contact.php">
									<i class="zmdi zmdi-phone m-r-5"></i>Kontak
								</a>
							</li>
						</ul>
					</nav>
				</div>
			</div>	
		</div>
	</header>
