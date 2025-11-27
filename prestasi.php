<?php 
$page_title = 'Prestasi - E-Mading Digital';
include 'partials/header.php';

try {
    // Get prestasi articles
    $prestasi_articles = $pdo->query("
        SELECT a.*, u.nama as penulis, u.avatar as penulis_avatar, k.nama_kategori,
        (SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel) as like_count,
        (SELECT COUNT(*) FROM komentar km WHERE km.id_artikel = a.id_artikel) as comment_count
        FROM artikel a 
        LEFT JOIN users u ON a.id_user = u.id_user 
        LEFT JOIN kategori k ON a.id_kategori = k.id_kategori 
        WHERE a.status = 'publish' AND k.nama_kategori LIKE '%prestasi%' 
        ORDER BY a.tanggal DESC
    ")->fetchAll();
} catch(Exception $e) {
    $prestasi_articles = [];
}
?>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item active">Prestasi</li>
                </ol>
            </nav>
            <h1 class="page-title">Prestasi SMK Bakti Nusantara</h1>
            <p class="page-subtitle">Berbagai pencapaian dan prestasi siswa di bidang akademik maupun non-akademik</p>
        </div>
    </div>

    <div class="main-content">
        <div class="container">
            <div class="row g-4">
                <?php if(!empty($prestasi_articles)): ?>
                    <?php foreach($prestasi_articles as $article): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100">
                            <img src="<?php echo !empty($article['gambar']) ? (strpos($article['gambar'], 'uploads/') === 0 ? $article['gambar'] : 'uploads/'.$article['gambar']) : 'https://via.placeholder.com/400x200?text=No+Image'; ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?php echo htmlspecialchars($article['judul']); ?>">
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-warning mb-2"><?php echo htmlspecialchars($article['nama_kategori']); ?></span>
                                <h5 class="card-title">
                                    <a href="blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="text-decoration-none text-dark">
                                        <?php echo htmlspecialchars($article['judul']); ?>
                                    </a>
                                </h5>
                                <div class="text-muted small mb-2">
                                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($article['penulis']); ?>
                                    <span class="mx-2">•</span>
                                    <i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($article['tanggal'])); ?>
                                </div>
                                <div class="mt-auto d-flex justify-content-between text-muted small">
                                    <span><i class="fas fa-heart"></i> <?php echo $article['like_count']; ?></span>
                                    <span><i class="fas fa-comment"></i> <?php echo $article['comment_count']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">Belum ada artikel prestasi tersedia</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php include 'partials/footer.php'; ?>