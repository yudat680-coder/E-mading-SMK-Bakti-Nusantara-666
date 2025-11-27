<?php
include 'partials/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT a.*, k.nama_kategori FROM artikel a JOIN kategori k ON a.id_kategori = k.id_kategori WHERE a.id_user = ? ORDER BY a.tanggal DESC");
$stmt->execute([$user_id]);
$articles = $stmt->fetchAll();
?>

<div class="container p-t-40 p-b-80">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <h2 class="f1-l-1 cl2 p-b-30">Artikel Saya</h2>
            
            <?php if (count($articles) > 0): ?>
                <?php foreach($articles as $article): ?>
                <div class="flex-wr-sb-s p-t-40 p-b-15 how-bor2">
                    <a href="blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="size-w-8 wrap-pic-w hov1 trans-03 w-full-sr575 m-b-25">
                        <img src="<?php echo !empty($article['gambar']) ? 'uploads/'.$article['gambar'] : 'assets/images/logoikon/baknews.png'; ?>" alt="<?php echo htmlspecialchars($article['judul']); ?>">
                    </a>

                    <div class="size-w-9 w-full-sr575 m-b-25">
                        <h5 class="p-b-12">
                            <a href="blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="f1-l-1 cl2 hov-cl10 trans-03 respon2">
                                <?php echo htmlspecialchars($article['judul']); ?>
                            </a>
                        </h5>

                        <div class="cl8 p-b-18">
                            <span class="f1-s-3">
                                <?php echo date('d F Y', strtotime($article['tanggal'])); ?>
                            </span>
                            
                            <span class="f1-s-3 m-rl-3">-</span>
                            
                            <span class="f1-s-3">
                                <?php echo htmlspecialchars($article['nama_kategori']); ?>
                            </span>
                            
                            <span class="f1-s-3 m-rl-3">-</span>
                            
                            <span class="f1-s-3 <?php echo $article['status'] == 'publish' ? 'cl10' : 'cl8'; ?>">
                                <?php echo ucfirst($article['status']); ?>
                            </span>
                        </div>

                        <p class="f1-s-1 cl6 p-b-24">
                            <?php echo htmlspecialchars(substr(strip_tags(isset($article['konten']) ? $article['konten'] : $article['isi']), 0, 200)) . '...'; ?>
                        </p>

                        <div>
                            <a href="blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="f1-s-1 cl9 hov-cl10 trans-03 m-r-15">
                                Lihat
                            </a>
                            <a href="<?php echo $_SESSION['user_role']; ?>/edit-article.php?id=<?php echo $article['id_artikel']; ?>" class="f1-s-1 cl9 hov-cl10 trans-03">
                                Edit
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center p-t-40 p-b-40">
                    <i class="zmdi zmdi-file-text" style="font-size: 4rem; color: #ccc;"></i>
                    <h4 class="f1-m-2 cl6 p-t-20">Belum ada artikel</h4>
                    <p class="f1-s-1 cl8">
                        <a href="<?php echo $_SESSION['user_role']; ?>/create-article.php" class="cl9 hov-cl10">Buat artikel pertama Anda</a>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>