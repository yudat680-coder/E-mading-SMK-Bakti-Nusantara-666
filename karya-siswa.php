<?php 
include 'partials/header.php';

// Get karya siswa articles
$karya_articles = $pdo->query("
    SELECT a.*, u.nama as penulis, u.avatar as penulis_avatar, k.nama_kategori,
    (SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel) as like_count,
    (SELECT COUNT(*) FROM komentar km WHERE km.id_artikel = a.id_artikel) as comment_count
    FROM artikel a 
    JOIN users u ON a.id_user = u.id_user 
    JOIN kategori k ON a.id_kategori = k.id_kategori 
    WHERE a.status = 'publish' AND k.nama_kategori LIKE '%karya%siswa%' 
    ORDER BY a.tanggal DESC
")->fetchAll();

// Get featured karya article
$featured_karya = !empty($karya_articles) ? $karya_articles[0] : null;
?>

<!-- Headline -->
<div class="container">
	<div class="bg0 flex-wr-sb-c p-rl-20 p-tb-8">
		<div class="f2-s-1 p-r-30 size-w-0 m-tb-6 flex-wr-s-c">
			<span class="text-uppercase cl2 p-r-8">
				Karya Siswa:
			</span>
			<span class="dis-inline-block cl6">
				Kreativitas dan Inovasi Siswa SMK Bakti Nusantara
			</span>
		</div>

		<form action="search.php" method="GET" class="pos-relative size-a-2 bo-1-rad-22 of-hidden bocl11 m-tb-6">
			<input class="f1-s-1 cl6 plh9 s-full p-l-25 p-r-45" type="text" name="q" placeholder="Cari karya siswa..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
			<button type="submit" class="flex-c-c size-a-1 ab-t-r fs-20 cl2 hov-cl10 trans-03">
				<i class="zmdi zmdi-search"></i>
			</button>
		</form>
	</div>
</div>

<!-- Featured Karya -->
<?php if($featured_karya): ?>
<section class="bg0">
	<div class="container">
		<div class="row m-rl--1">
			<div class="col-md-8 p-rl-1 p-b-2">
				<div class="bg-img1 size-a-3 how1 pos-relative" style="background-image: url(<?php echo !empty($featured_karya['gambar']) ? (file_exists($featured_karya['gambar']) ? $featured_karya['gambar'] : (file_exists('uploads/'.$featured_karya['gambar']) ? 'uploads/'.$featured_karya['gambar'] : 'assets/assets/images/logoikon/baknews.png')) : 'assets/assets/images/logoikon/baknews.png'; ?>);">
					<a href="blog-detail.php?id=<?php echo $featured_karya['id_artikel']; ?>" class="dis-block how1-child1 trans-03"></a>

					<div class="flex-col-e-s s-full p-rl-25 p-tb-20">
						<a href="#" class="dis-block how1-child2 f1-s-2 cl0 bo-all-1 bocl0 hov-btn1 trans-03 p-rl-5 p-t-2">
							<?php echo htmlspecialchars($featured_karya['nama_kategori']); ?>
						</a>

						<h3 class="how1-child2 m-t-14 m-b-10">
							<a href="blog-detail.php?id=<?php echo $featured_karya['id_artikel']; ?>" class="how-txt1 size-a-6 f1-l-1 cl0 hov-cl10 trans-03">
								<?php echo htmlspecialchars($featured_karya['judul']); ?>
							</a>
						</h3>

						<span class="how1-child2">
							<span class="f1-s-4 cl11">
								<?php echo htmlspecialchars($featured_karya['penulis']); ?>
							</span>
							<span class="f1-s-3 cl11 m-rl-3">-</span>
							<span class="f1-s-3 cl11">
								<?php echo date('M d, Y', strtotime($featured_karya['tanggal'])); ?>
							</span>
						</span>
					</div>
				</div>
			</div>

			<div class="col-md-4 p-rl-1">
				<div class="p-l-10 p-rl-0-sr991 p-b-20">
					<div>
						<h5 class="f1-m-3 cl0 p-b-16">
							Tentang Karya Siswa
						</h5>
						<p class="f1-s-1 cl6 p-b-24">
							Ruang untuk menampilkan kreativitas, inovasi, dan karya-karya terbaik dari siswa-siswi SMK Bakti Nusantara.
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- Karya Siswa Articles -->
<section class="bg0 p-t-70">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-10 col-lg-8">
				<div class="p-b-20">
					<div class="tab01 p-b-20">
						<div class="tab01-head how2 how2-cl1 bocl12 flex-s-c m-r-10 m-r-0-sr991">
							<h3 class="f1-m-2 cl12 tab01-title">
								Karya Siswa
							</h3>
						</div>

						<div class="tab-content p-t-35">
							<div class="row">
								<?php if(!empty($karya_articles)): ?>
									<?php foreach($karya_articles as $index => $article): ?>
										<div class="col-sm-6 p-r-25 p-r-15-sr991 m-b-30">
											<div class="flex-wr-sb-s">
												<a href="blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="size-w-1 wrap-pic-w hov1 trans-03">
													<img src="<?php echo !empty($article['gambar']) ? (file_exists($article['gambar']) ? $article['gambar'] : (file_exists('uploads/'.$article['gambar']) ? 'uploads/'.$article['gambar'] : 'images/post-0'.($index%4+1).'.jpg')) : 'images/post-0'.($index%4+1).'.jpg'; ?>" alt="<?php echo htmlspecialchars($article['judul']); ?>">
												</a>

												<div class="size-w-2">
													<h5 class="p-b-5">
														<a href="blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="f1-s-5 cl3 hov-cl10 trans-03">
															<?php echo htmlspecialchars(substr($article['judul'], 0, 60)) . (strlen($article['judul']) > 60 ? '...' : ''); ?>
														</a>
													</h5>

													<span class="cl8">
														<a href="#" class="f1-s-6 cl8 hov-cl10 trans-03">
															<?php echo htmlspecialchars($article['nama_kategori']); ?>
														</a>
														<span class="f1-s-3 m-rl-3">-</span>
														<span class="f1-s-3">
															<?php echo date('M d, Y', strtotime($article['tanggal'])); ?>
														</span>
													</span>

													<p class="f1-s-1 cl6 p-t-10">
														<?php echo htmlspecialchars(substr(strip_tags($article['konten']), 0, 100)) . '...'; ?>
													</p>
													<div class="flex-wr-s-s p-t-8">
														<span class="f1-s-3 cl8 p-r-15"><i class="zmdi zmdi-favorite"></i> <?php echo $article['like_count']; ?></span>
														<span class="f1-s-3 cl8"><i class="zmdi zmdi-comment"></i> <?php echo $article['comment_count']; ?></span>
													</div>
												</div>
											</div>
										</div>
									<?php endforeach; ?>
								<?php else: ?>
									<div class="col-12 text-center p-4">
										<p class="cl6">Belum ada karya siswa tersedia</p>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php include 'partials/footer.php'; ?>
