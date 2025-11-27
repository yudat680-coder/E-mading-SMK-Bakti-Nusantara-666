<?php 
include 'partials/header.php';

$articles = $pdo->query("SELECT a.*, u.nama as penulis, k.nama_kategori FROM artikel a JOIN users u ON a.id_user = u.id_user JOIN kategori k ON a.id_kategori = k.id_kategori WHERE a.status = 'publish' AND k.nama_kategori = 'Informasi' ORDER BY a.tanggal DESC")->fetchAll();
?>

<div class="container">
    <div class="bg0 flex-wr-sb-c p-rl-20 p-tb-8">
        <div class="f2-s-1 p-r-30 m-tb-6">
            <a href="index.php" class="breadcrumb-item f1-s-3 cl9">Home</a>
            <span class="breadcrumb-item f1-s-3 cl9">Informasi</span>
        </div>
    </div>
</div>

<div class="container p-t-4 p-b-40">
    <h2 class="f1-l-1 cl2">Informasi</h2>
</div>

<section class="bg0 p-b-55">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8 p-b-80">
                <div class="p-r-10 p-r-0-sr991">
                    <div class="m-t--65 p-b-40">
                        <?php if (!empty($articles)): ?>
                            <?php foreach ($articles as $article): ?>
                            <div class="flex-col-s-c how-bor2 p-t-65 p-b-40">
                                <a href="#" class="f1-s-10 cl2 text-uppercase txt-center hov-cl10 trans-03 p-b-40"><?php echo htmlspecialchars($article['nama_kategori']); ?></a>
                                <h5 class="p-b-17 txt-center">
                                    <a href="blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="f1-l-1 cl2 hov-cl10 trans-03 respon2"><?php echo htmlspecialchars($article['judul']); ?></a>
                                </h5>
                                <div class="cl8 txt-center p-b-24">
                                    <a href="#" class="f1-s-4 cl8 hov-cl10 trans-03">by <?php echo htmlspecialchars($article['penulis']); ?></a>
                                    <span class="f1-s-3 m-rl-3">-</span>
                                    <span class="f1-s-3"><?php echo date('M d', strtotime($article['tanggal'])); ?></span>
                                </div>
                                <?php if (!empty($article['gambar']) && file_exists('uploads/'.$article['gambar'])): ?>
                                <a href="blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="wrap-pic-w hov1 trans-03 m-b-30">
                                    <img src="uploads/<?php echo htmlspecialchars($article['gambar']); ?>" alt="IMG">
                                </a>
                                <?php endif; ?>
                                <p class="f1-s-11 cl6 txt-center p-b-22"><?php echo htmlspecialchars(substr($article['isi'], 0, 200)) . '...'; ?></p>
                                <a href="blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="f1-s-1 cl9 hov-cl10 trans-03">Read More <i class="m-l-2 fa fa-long-arrow-alt-right"></i></a>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="txt-center cl6">Belum ada artikel informasi</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>