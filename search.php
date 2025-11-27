<?php 
include 'partials/header.php';

$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';
$kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';
$tanggal_dari = isset($_GET['dari']) ? trim($_GET['dari']) : '';
$tanggal_sampai = isset($_GET['sampai']) ? trim($_GET['sampai']) : '';
$articles = [];

// Get all categories for filter
$categories = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();

// Build query
$where = ["a.status = 'publish'"];
$params = [];

if (!empty($search_query)) {
    $where[] = "(a.judul LIKE ? OR a.konten LIKE ?)";
    $search_term = '%' . $search_query . '%';
    $params[] = $search_term;
    $params[] = $search_term;
}

if (!empty($kategori)) {
    $where[] = "k.nama_kategori = ?";
    $params[] = $kategori;
}

if (!empty($tanggal_dari)) {
    $where[] = "DATE(a.tanggal) >= ?";
    $params[] = $tanggal_dari;
}

if (!empty($tanggal_sampai)) {
    $where[] = "DATE(a.tanggal) <= ?";
    $params[] = $tanggal_sampai;
}

$sql = "SELECT a.*, u.nama as penulis, u.avatar as penulis_avatar, k.nama_kategori 
        FROM artikel a 
        JOIN users u ON a.id_user = u.id_user 
        JOIN kategori k ON a.id_kategori = k.id_kategori 
        WHERE " . implode(' AND ', $where) . "
        ORDER BY a.tanggal DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();
?>

<style>
.search-container {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
    padding: 20px 0;
}
.search-header {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    padding: 15px;
}
.article-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}
@media (max-width: 768px) {
    .card .row .col-md-4 {
        height: 200px;
    }
    .card-body {
        padding: 20px !important;
    }
}
</style>

<div class="search-container">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="search-header">
                <div class="text-center mb-3">
                    <h4 style="color: #2d3748; font-weight: 600; margin-bottom: 5px;">🔍 Pencarian Artikel</h4>
                    <p style="color: #718096; margin: 0; font-size: 14px;">Temukan artikel yang Anda cari dengan mudah</p>
                </div>
                
                <!-- Filter Form -->
                <form method="GET" class="mb-3" style="background: #f8f9fa; padding: 15px; border-radius: 8px; box-shadow: 0 1px 5px rgba(0,0,0,0.1);">
                    <div class="row g-2">
                        <div class="col-12 mb-2">
                            <input type="text" name="q" class="form-control form-control-sm" placeholder="🔍 Cari artikel..." value="<?php echo htmlspecialchars($search_query); ?>" style="padding: 8px 12px; border: 1px solid #dee2e6; border-radius: 6px; font-size: 14px;">
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label" style="font-size: 12px; font-weight: 500; color: #6c757d; margin-bottom: 3px;">📂 Kategori</label>
                            <select name="kategori" class="form-select form-select-sm" style="padding: 6px 10px; font-size: 13px;">
                                <option value="">🌟 Semua</option>
                                <option value="Prestasi" <?php echo $kategori == 'Prestasi' ? 'selected' : ''; ?>>🏆 Prestasi</option>
                                <option value="Kegiatan" <?php echo $kategori == 'Kegiatan' ? 'selected' : ''; ?>>📅 Kegiatan</option>
                                <option value="Opini" <?php echo $kategori == 'Opini' ? 'selected' : ''; ?>>✍️ Opini</option>
                                <option value="Informasi" <?php echo $kategori == 'Informasi' ? 'selected' : ''; ?>>ℹ️ Informasi</option>
                                <option value="Karya Siswa" <?php echo $kategori == 'Karya Siswa' ? 'selected' : ''; ?>>🎨 Karya Siswa</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label" style="font-size: 12px; font-weight: 500; color: #6c757d; margin-bottom: 3px;">📅 Dari</label>
                            <input type="date" name="dari" class="form-control form-control-sm" value="<?php echo htmlspecialchars($tanggal_dari); ?>" style="padding: 6px 10px; font-size: 13px;">
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label" style="font-size: 12px; font-weight: 500; color: #6c757d; margin-bottom: 3px;">📅 Sampai</label>
                            <input type="date" name="sampai" class="form-control form-control-sm" value="<?php echo htmlspecialchars($tanggal_sampai); ?>" style="padding: 6px 10px; font-size: 13px;">
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label" style="font-size: 12px; color: transparent; margin-bottom: 3px;">&nbsp;</label>
                            <button type="submit" class="btn btn-primary btn-sm w-100" style="padding: 6px 12px; font-size: 13px; font-weight: 500;">
                                🔍 Cari
                            </button>
                        </div>
                    </div>
                    <?php if (!empty($search_query) || !empty($kategori) || !empty($tanggal_dari) || !empty($tanggal_sampai)): ?>
                    <div class="row mt-2">
                        <div class="col-12 text-center">
                            <a href="search.php" class="btn btn-secondary btn-sm" style="padding: 4px 12px; font-size: 12px; text-decoration: none;">
                                🔄 Reset Filter
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                </form>
                
                <!-- Quick Category Filters -->
                <div class="mb-3">
                    <p style="font-weight: 500; color: #6c757d; margin-bottom: 8px; font-size: 13px;">🔥 Kategori Populer:</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="search.php?kategori=Prestasi" class="btn btn-sm" style="background: <?php echo $kategori == 'Prestasi' ? '#007bff' : '#f8f9fa'; ?>; color: <?php echo $kategori == 'Prestasi' ? 'white' : '#495057'; ?>; padding: 4px 10px; border: 1px solid <?php echo $kategori == 'Prestasi' ? '#007bff' : '#dee2e6'; ?>; border-radius: 15px; text-decoration: none; font-size: 12px;">
                            🏆 Prestasi
                        </a>
                        <a href="search.php?kategori=Kegiatan" class="btn btn-sm" style="background: <?php echo $kategori == 'Kegiatan' ? '#28a745' : '#f8f9fa'; ?>; color: <?php echo $kategori == 'Kegiatan' ? 'white' : '#495057'; ?>; padding: 4px 10px; border: 1px solid <?php echo $kategori == 'Kegiatan' ? '#28a745' : '#dee2e6'; ?>; border-radius: 15px; text-decoration: none; font-size: 12px;">
                            📅 Kegiatan
                        </a>
                        <a href="search.php?kategori=Opini" class="btn btn-sm" style="background: <?php echo $kategori == 'Opini' ? '#ffc107' : '#f8f9fa'; ?>; color: <?php echo $kategori == 'Opini' ? 'black' : '#495057'; ?>; padding: 4px 10px; border: 1px solid <?php echo $kategori == 'Opini' ? '#ffc107' : '#dee2e6'; ?>; border-radius: 15px; text-decoration: none; font-size: 12px;">
                            ✍️ Opini
                        </a>
                        <a href="search.php?kategori=Informasi" class="btn btn-sm" style="background: <?php echo $kategori == 'Informasi' ? '#17a2b8' : '#f8f9fa'; ?>; color: <?php echo $kategori == 'Informasi' ? 'white' : '#495057'; ?>; padding: 4px 10px; border: 1px solid <?php echo $kategori == 'Informasi' ? '#17a2b8' : '#dee2e6'; ?>; border-radius: 15px; text-decoration: none; font-size: 12px;">
                            ℹ️ Informasi
                        </a>
                        <a href="search.php?kategori=Karya Siswa" class="btn btn-sm" style="background: <?php echo $kategori == 'Karya Siswa' ? '#e83e8c' : '#f8f9fa'; ?>; color: <?php echo $kategori == 'Karya Siswa' ? 'white' : '#495057'; ?>; padding: 4px 10px; border: 1px solid <?php echo $kategori == 'Karya Siswa' ? '#e83e8c' : '#dee2e6'; ?>; border-radius: 15px; text-decoration: none; font-size: 12px;">
                            🎨 Karya Siswa
                        </a>
                        <?php if (!empty($kategori)): ?>
                        <a href="search.php" class="btn btn-sm" style="background: #6c757d; color: white; padding: 4px 10px; border: 1px solid #6c757d; border-radius: 15px; text-decoration: none; font-size: 12px;">
                            🌟 Semua
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                
            </div>
            
            <!-- Search Results Info -->
            <div class="mb-3">
                <div class="alert alert-info border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; color: white; padding: 12px 15px; margin-bottom: 0;">
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <div>
                            <strong style="font-size: 14px;">
                                📊 <?php echo count($articles); ?> artikel ditemukan
                            </strong>
                            <div style="font-size: 12px; opacity: 0.9; margin-top: 2px;">
                                <?php if (!empty($search_query)): ?>
                                    untuk "<strong><?php echo htmlspecialchars($search_query); ?></strong>"
                                <?php endif; ?>
                                <?php if (!empty($kategori)): ?>
                                    di kategori <strong><?php echo htmlspecialchars($kategori); ?></strong>
                                <?php endif; ?>
                                <?php if (!empty($tanggal_dari) || !empty($tanggal_sampai)): ?>
                                    <?php if (!empty($tanggal_dari) && !empty($tanggal_sampai)): ?>
                                        dari <?php echo date('d/m/Y', strtotime($tanggal_dari)); ?> sampai <?php echo date('d/m/Y', strtotime($tanggal_sampai)); ?>
                                    <?php elseif (!empty($tanggal_dari)): ?>
                                        sejak <?php echo date('d/m/Y', strtotime($tanggal_dari)); ?>
                                    <?php else: ?>
                                        sampai <?php echo date('d/m/Y', strtotime($tanggal_sampai)); ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if (!empty($search_query) || !empty($kategori) || !empty($tanggal_dari) || !empty($tanggal_sampai)): ?>
                        <div>
                            <a href="search.php" class="btn btn-light btn-sm" style="border-radius: 15px; padding: 4px 10px; font-size: 12px;">
                                🔄 Reset
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if (!empty($articles)): ?>
                <div class="row">
                    <?php foreach($articles as $article): ?>
                    <?php 
                    $image_path = 'assets/images/logoikon/baknews.png';
                    if (!empty($article['gambar'])) {
                        $image_path = strpos($article['gambar'], 'uploads/') === 0 ? $article['gambar'] : 'uploads/'.$article['gambar'];
                    }
                    ?>
                    <div class="col-12 mb-4">
                        <div class="card h-100 shadow-sm border-0" style="border-radius: 15px; overflow: hidden; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.15)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <div style="position: relative; height: 250px; overflow: hidden;">
                                        <img src="<?php echo htmlspecialchars($image_path); ?>" alt="<?php echo htmlspecialchars($article['judul']); ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                        <div style="position: absolute; top: 15px; left: 15px;">
                                            <span class="badge" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 8px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">
                                                📂 <?php echo htmlspecialchars($article['nama_kategori']); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body p-4">
                                        <h5 class="card-title mb-3" style="font-weight: 600; color: #2d3748; line-height: 1.4;">
                                            <a href="blog-detail.php?id=<?php echo $article['id_artikel']; ?>" style="text-decoration: none; color: inherit; transition: color 0.3s ease;" onmouseover="this.style.color='#667eea'" onmouseout="this.style.color='#2d3748'">
                                                <?php echo htmlspecialchars($article['judul']); ?>
                                            </a>
                                        </h5>
                                        
                                        <div class="d-flex align-items-center mb-3" style="gap: 12px;">
                                            <?php if (!empty($article['penulis_avatar']) && file_exists('uploads/'.$article['penulis_avatar'])): ?>
                                                <img src="uploads/<?php echo htmlspecialchars($article['penulis_avatar']); ?>" alt="<?php echo htmlspecialchars($article['penulis']); ?>" style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover; border: 2px solid #e2e8f0;">
                                            <?php else: ?>
                                                <div style="width: 35px; height: 35px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px;">
                                                    <?php echo strtoupper(substr($article['penulis'], 0, 1)); ?>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <div style="font-weight: 500; color: #4a5568; font-size: 14px;">
                                                    <?php echo htmlspecialchars($article['penulis']); ?>
                                                </div>
                                                <div style="color: #718096; font-size: 12px;">
                                                    📅 <?php echo date('d F Y', strtotime($article['tanggal'])); ?>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <p class="card-text mb-3" style="color: #718096; line-height: 1.6; font-size: 14px;">
                                            <?php echo htmlspecialchars(substr(strip_tags($article['konten']), 0, 150)) . '...'; ?>
                                        </p>
                                        
                                        <a href="blog-detail.php?id=<?php echo $article['id_artikel']; ?>" class="btn" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 10px 20px; border-radius: 25px; font-size: 14px; font-weight: 500; text-decoration: none; transition: all 0.3s ease;" onmouseover="this.style.transform='translateX(5px)'; this.style.boxShadow='0 5px 15px rgba(102,126,234,0.4)'" onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='none'">
                                            📖 Baca Selengkapnya
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <div class="card border-0" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 20px; padding: 40px;">
                        <div style="font-size: 4rem; color: #adb5bd; margin-bottom: 20px;">🔍</div>
                        <h4 style="color: #495057; font-weight: 600; margin-bottom: 15px;">
                            <?php if (!empty($search_query)): ?>
                                Tidak ada artikel ditemukan
                            <?php else: ?>
                                Mulai pencarian artikel
                            <?php endif; ?>
                        </h4>
                        <p style="color: #6c757d; margin-bottom: 0;">
                            <?php if (!empty($search_query)): ?>
                                Tidak ada artikel yang cocok dengan "<strong><?php echo htmlspecialchars($search_query); ?></strong>". Coba kata kunci lain atau ubah filter pencarian.
                            <?php else: ?>
                                Masukkan kata kunci di atas untuk mencari artikel yang Anda inginkan.
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>

<?php include 'partials/footer.php'; ?>