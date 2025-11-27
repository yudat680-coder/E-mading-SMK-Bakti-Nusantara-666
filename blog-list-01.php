<?php 
$page_title = 'Semua Artikel - E-Mading Digital';
include 'partials/header.php';

// Get all published articles
$articles = $pdo->query("
    SELECT a.*, u.nama as penulis, u.avatar as penulis_avatar, k.nama_kategori,
    (SELECT COUNT(*) FROM likes l WHERE l.id_artikel = a.id_artikel) as like_count,
    (SELECT COUNT(*) FROM komentar km WHERE km.id_artikel = a.id_artikel) as comment_count
    FROM artikel a 
    JOIN users u ON a.id_user = u.id_user 
    JOIN kategori k ON a.id_kategori = k.id_kategori 
    WHERE a.status = 'publish' 
    ORDER BY a.tanggal DESC
")->fetchAll();
?>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item active">Semua Artikel</li>
                </ol>
            </nav>
            <h1 class="page-title">Semua Artikel</h1>
            <p class="page-subtitle">Kumpulan artikel terbaru dari E-Mading Digital</p>
        </div>
    </div>

    <div class="main-content">

        <div class="container">
            <div class="row g-4">
                <?php if(!empty($articles)): ?>
                    <?php foreach($articles as $article): ?>
                    <div class="col-lg-6">
                        <div class="card h-100">
                            <div class="row g-0 h-100">
                                <div class="col-md-4">
                                    <img src="<?php echo !empty($article['gambar']) ? (strpos($article['gambar'], 'uploads/') === 0 ? $article['gambar'] : 'uploads/'.$article['gambar']) : 'assets/images/logoikon/baknews.png'; ?>" 
                                         class="img-fluid rounded-start h-100" 
                                         style="object-fit: cover;" 
                                         alt="<?php echo htmlspecialchars($article['judul']); ?>">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body d-flex flex-column h-100">
                                        <div>
                                            <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($article['nama_kategori']); ?></span>
                                            <h5 class="card-title">
                                                <a href="blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="text-decoration-none text-dark">
                                                    <?php echo htmlspecialchars($article['judul']); ?>
                                                </a>
                                            </h5>
                                            <p class="card-text text-muted small mb-2">
                                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($article['penulis']); ?>
                                                <span class="mx-2">•</span>
                                                <i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($article['tanggal'])); ?>
                                            </p>
                                            <p class="card-text">
                                                <?php echo htmlspecialchars(substr(strip_tags($article['konten']), 0, 100)) . '...'; ?>
                                            </p>
                                        </div>
                                        <div class="mt-auto">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="text-muted small">
                                                    <span><i class="fas fa-heart"></i> <?php echo $article['like_count']; ?></span>
                                                    <span class="ms-3"><i class="fas fa-comment"></i> <?php echo $article['comment_count']; ?></span>
                                                </div>
                                                <a href="blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="btn btn-primary btn-sm">
                                                    Baca Selengkapnya
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-newspaper" style="font-size: 4rem; color: #ccc;"></i>
                            <h4 class="mt-3">Belum Ada Artikel</h4>
                            <p class="text-muted">Artikel akan muncul di sini setelah dipublikasikan.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>



    </div>

<?php include 'partials/footer.php'; ?>