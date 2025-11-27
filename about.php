<?php 
$page_title = 'Tentang Kami - E-Mading Digital';
include 'partials/header.php';
?>

	
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item active">Tentang Kami</li>
                </ol>
            </nav>
            <h1 class="page-title">Tentang E-Mading Digital</h1>
            <p class="page-subtitle">Mengenal lebih dekat platform digital SMK Bakti Nusantara</p>
        </div>
    </div>

    <div class="main-content">

	<!-- Content -->
	<section class="bg0 p-b-110">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-7 col-lg-8 p-b-30">
					<div class="p-r-10 p-r-0-sr991">
						<p class="f1-s-11 cl6 p-b-25">
						E-Mading Digital SMK Bakti Nusantara 666 adalah media informasi sekolah berbasis digital yang dirancang untuk menghadirkan berita, pengumuman, karya siswa, dan berbagai kegiatan sekolah secara cepat, menarik, dan mudah diakses.

Kami hadir sebagai bentuk inovasi untuk menggantikan mading konvensional menjadi platform modern yang mampu mengikuti perkembangan teknologi. Melalui E-Mading, seluruh warga sekolah dapat menikmati informasi terbaru kapan saja dan di mana saja.

Visi

Menjadi pusat informasi digital yang kreatif, informatif, dan inspiratif bagi seluruh warga SMK Bakti Nusantara 666.

Misi

Menyediakan informasi sekolah secara cepat, akurat, dan up-to-date.

Mendorong kreativitas siswa melalui publikasi karya dan konten positif.

Membangun budaya literasi digital di lingkungan sekolah.

Menjadi wadah komunikasi yang efektif antara siswa, guru, dan masyarakat.

Dengan semangat kolaborasi dan inovasi, E-Mading Digital SMK Bakti Nusantara 666 berkomitmen untuk terus berkembang dan menjadi media kebanggaan sekolah.
					</div>
				</div>
				
				<!-- Sidebar -->
				<div class="col-md-5 col-lg-4 p-b-30">
					<div class="p-l-10 p-rl-0-sr991 p-t-5">
						<!-- Popular Posts -->
						<div>
							<div class="how2 how2-cl4 flex-s-c">
								<h3 class="f1-m-2 cl3 tab01-title">
									Artikel Populer
								</h3>
							</div>

							<ul class="p-t-35">
								<?php
								$popularStmt = $pdo->query("SELECT a.*, k.nama_kategori, u.nama as author_name 
									FROM artikel a 
									LEFT JOIN kategori k ON a.id_kategori = k.id_kategori 
									LEFT JOIN users u ON a.id_user = u.id_user 
									WHERE a.status = 'published' 
									ORDER BY a.views DESC 
									LIMIT 3");
								$popularArticles = $popularStmt->fetchAll();
								
								if(count($popularArticles) > 0):
									foreach($popularArticles as $article):
								?>
								<li class="flex-wr-sb-s p-b-30">
									<a href="article-detail.php?id=<?php echo $article['id_artikel']; ?>" class="size-w-10 wrap-pic-w hov1 trans-03">
										<?php if($article['gambar']): ?>
											<img src="uploads/<?php echo htmlspecialchars($article['gambar']); ?>" alt="<?php echo htmlspecialchars($article['judul']); ?>">
										<?php else: ?>
											<img src="assets/images/logoikon/baknews.png" alt="<?php echo htmlspecialchars($article['judul']); ?>">
										<?php endif; ?>
									</a>

									<div class="size-w-11">
										<h6 class="p-b-4">
											<a href="article-detail.php?id=<?php echo $article['id_artikel']; ?>" class="f1-s-5 cl3 hov-cl10 trans-03">
												<?php echo htmlspecialchars(substr($article['judul'], 0, 50)) . (strlen($article['judul']) > 50 ? '...' : ''); ?>
											</a>
										</h6>

										<span class="cl8 txt-center p-b-24">
											<a href="<?php echo strtolower($article['nama_kategori']); ?>.php" class="f1-s-6 cl8 hov-cl10 trans-03">
												<?php echo htmlspecialchars($article['nama_kategori']); ?>
											</a>

											<span class="f1-s-3 m-rl-3">
												-
											</span>

											<span class="f1-s-3">
												<?php echo date('M d', strtotime($article['created_at'])); ?>
											</span>
										</span>
									</div>
								</li>
								<?php 
									endforeach;
								else:
								?>
								<li class="p-t-20 p-b-20 text-center">
									<p class="f1-s-5 cl8">Belum ada artikel populer</p>
								</li>
								<?php endif; ?>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

    </div>

<?php include 'partials/footer.php'; ?>