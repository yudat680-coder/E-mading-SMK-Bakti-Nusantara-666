<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Get user profile for header
$user_stmt = $pdo->prepare("SELECT nama, avatar FROM users WHERE id_user = ?");
$user_stmt->execute([$_SESSION['user_id']]);
$user = $user_stmt->fetch();

// Get all articles
$articles = $pdo->query("
    SELECT a.id_artikel, a.judul, a.konten, a.status, a.tanggal, u.nama, u.avatar, k.nama_kategori 
    FROM artikel a 
    JOIN users u ON a.id_user = u.id_user 
    JOIN kategori k ON a.id_kategori = k.id_kategori 
    ORDER BY a.tanggal DESC
")->fetchAll();

// Get categories for form
$categories = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Artikel | E-Mading</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f8fafc;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }
        
        .sidebar { width: 260px; height: 100vh; background: white; position: fixed; left: 0; top: 0; z-index: 1000; box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
        .sidebar-header { padding: 1.5rem; border-bottom: 1px solid #e5e7eb; }
        .sidebar-brand { font-weight: 700; font-size: 1.2rem; color: var(--primary-color); text-decoration: none; }
        .sidebar-nav { padding: 1rem 0; }
        .nav-item { margin: 0.25rem 1rem; }
        .nav-link { display: flex; align-items: center; padding: 0.75rem 1rem; color: var(--text-dark); text-decoration: none; border-radius: 8px; transition: all 0.3s; }
        .nav-link:hover, .nav-link.active { background: var(--primary-color); color: white; }
        .nav-link i { width: 20px; margin-right: 0.75rem; }
        .nav-section { padding: 0.5rem 1rem; font-size: 0.75rem; font-weight: 600; color: var(--text-light); text-transform: uppercase; }
        
        .header { height: 70px; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: fixed; top: 0; left: 260px; right: 0; z-index: 999; display: flex; align-items: center; justify-content: space-between; padding: 0 2rem; }
        .header-title { font-weight: 600; color: var(--text-dark); }
        
        .main-content { margin-left: 260px; margin-top: 70px; padding: 2rem; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 25px rgba(0,0,0,0.08); }
        .table th { border: none; font-weight: 600; color: var(--text-dark); }
        .btn-primary { background: var(--primary-color); border: none; border-radius: 8px; }
        
        .mobile-toggle { display: none; background: none; border: none; font-size: 1.25rem; color: var(--text-dark); }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .header {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .mobile-toggle {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="dashboard.php" class="sidebar-brand d-flex align-items-center">
                E-Mading Digital
            </a>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">Dashboard</div>
            <div class="nav-item">
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-home"></i>Dashboard
                </a>
            </div>
            
            <div class="nav-section">Manajemen</div>
            <div class="nav-item">
                <a href="users.php" class="nav-link">
                    <i class="fas fa-users"></i>Kelola Users
                </a>
            </div>
            <div class="nav-item">
                <a href="articles.php" class="nav-link active">
                    <i class="fas fa-newspaper"></i>Kelola Artikel
                </a>
            </div>
            <div class="nav-item">
                <a href="categories.php" class="nav-link">
                    <i class="fas fa-tags"></i>Kelola Kategori
                </a>
            </div>
            <div class="nav-item">
                <a href="reports.php" class="nav-link">
                    <i class="fas fa-chart-bar"></i>Laporan
                </a>
            </div>
            
            <div class="nav-section">Akun</div>
            <div class="nav-item">
                <a href="profile.php" class="nav-link">
                    <i class="fas fa-user"></i>Profil Saya
                </a>
            </div>
            <div class="nav-item">
                <a href="../index.php" class="nav-link">
                    <i class="fas fa-globe"></i>Lihat Website
                </a>
            </div>
        </nav>
    </div>
    
    <div class="header">
        <button class="mobile-toggle d-md-none" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <div class="header-title">Kelola Artikel</div>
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

    <div class="main-content">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Daftar Artikel</h5>
                            <div class="card-header-right">
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addArticleModal">
                                    <i class="fas fa-plus"></i> Tambah Artikel
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Judul</th>
                                            <th>Penulis</th>
                                            <th>Kategori</th>
                                            <th>Status</th>
                                            <th>Tanggal</th>
                                            <th class="text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($articles)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <i class="fas fa-file-text" style="font-size: 3rem; color: #ccc;"></i>
                                                <p class="text-muted">Belum ada artikel</p>
                                            </td>
                                        </tr>
                                        <?php else: ?>
                                        <?php foreach($articles as $article): ?>
                                        <tr>
                                            <td>
                                                <h6 class="mb-1"><?php echo htmlspecialchars($article['judul']); ?></h6>
                                                <p class="text-muted m-b-0"><?php echo substr(strip_tags($article['konten']), 0, 100) . '...'; ?></p>
                                            </td>
                                            <td>
                                                <div class="d-inline-block align-middle">
                                                    <?php if (!empty($article['avatar']) && file_exists('../uploads/'.$article['avatar'])): ?>
                                                        <img src="../uploads/<?php echo htmlspecialchars($article['avatar']); ?>" alt="user image" class="img-radius wid-40 align-top m-r-15" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                                    <?php else: ?>
                                                        <div class="img-radius wid-40 align-top m-r-15" style="width: 40px; height: 40px; border-radius: 50%; background: #4680ff; color: white; display: inline-flex; align-items: center; justify-content: center; font-weight: bold;">
                                                            <?php echo strtoupper(substr($article['nama'], 0, 1)); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="d-inline-block">
                                                        <h6><?php echo htmlspecialchars($article['nama']); ?></h6>
                                                        <p class="text-muted m-b-0">Penulis</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($article['nama_kategori']); ?></td>
                                            <td>
                                                <?php 
                                                $badgeClass = 'bg-secondary';
                                                if($article['status'] == 'publish') $badgeClass = 'bg-success';
                                                elseif($article['status'] == 'pending') $badgeClass = 'bg-warning';
                                                elseif($article['status'] == 'draft') $badgeClass = 'bg-secondary';
                                                elseif($article['status'] == 'rejected') $badgeClass = 'bg-danger';
                                                ?>
                                                <span class="badge <?php echo $badgeClass; ?>">
                                                    <?php echo ucfirst($article['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($article['tanggal'])); ?></td>
                                            <td class="text-right">
                                                <button class="btn btn-sm btn-primary me-1" title="Details" onclick="showDetails(<?php echo $article['id_artikel']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if($article['status'] != 'publish'): ?>
                                                <button class="btn btn-sm btn-success me-1" title="Approve" onclick="approveArticle(<?php echo $article['id_artikel']; ?>)">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <?php endif; ?>
                                                <?php if($article['status'] != 'rejected'): ?>
                                                <button class="btn btn-sm btn-danger me-1" title="Reject" onclick="rejectArticle(<?php echo $article['id_artikel']; ?>)">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <?php endif; ?>
                                                <a href="edit-article.php?id=<?php echo $article['id_artikel']; ?>" class="btn btn-sm btn-info me-1" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button class="btn btn-sm btn-warning" title="Hapus" onclick="deleteArticle(<?php echo $article['id_artikel']; ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    
    <!-- Add Article Modal -->
    <div class="modal fade" id="addArticleModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Artikel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addArticleForm">
                        <div class="mb-3">
                            <label class="form-label">Judul</label>
                            <input type="text" class="form-control" id="addJudul" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-control" id="addKategori" required>
                                <?php
                                $categories = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
                                foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id_kategori']; ?>"><?php echo $cat['nama_kategori']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gambar</label>
                            <input type="file" class="form-control" id="addGambar" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG, GIF (Max: 2MB)</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Isi Artikel</label>
                            <textarea class="form-control" id="addIsi" rows="5" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-control" id="addStatus">
                                <option value="draft">Draft</option>
                                <option value="pending">Pending Review</option>
                                <option value="publish">Publish</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Article Modal -->
    <div class="modal fade" id="editArticleModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Artikel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editArticleForm">
                        <input type="hidden" id="editId">
                        <div class="mb-3">
                            <label class="form-label">Judul</label>
                            <input type="text" class="form-control" id="editJudul" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-control" id="editKategori" required>
                                <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id_kategori']; ?>"><?php echo $cat['nama_kategori']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gambar</label>
                            <input type="file" class="form-control" id="editGambar" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG, GIF (Max: 2MB). Kosongkan jika tidak ingin mengubah gambar.</small>
                            <div id="currentImage" class="mt-2"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Isi Artikel</label>
                            <textarea class="form-control" id="editIsi" rows="5" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-control" id="editStatus">
                                <option value="draft">Draft</option>
                                <option value="pending">Pending Review</option>
                                <option value="publish">Publish</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Details Modal -->
    <div class="modal fade" id="detailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white">Detail Artikel</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="detailsContent">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted">Memuat data...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" onclick="acceptDetails()">Terima</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('addArticleForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            addArticle();
        });

        document.getElementById('editArticleForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            updateArticle();
        });

        function addArticle() {
            const judul = document.getElementById('addJudul').value.trim();
            const isi = document.getElementById('addIsi').value.trim();
            const kategori = document.getElementById('addKategori').value;
            const status = document.getElementById('addStatus').value;
            
            if (!judul || !isi) {
                alert('Judul dan isi artikel tidak boleh kosong');
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'add');
            formData.append('judul', judul);
            formData.append('isi', isi);
            formData.append('id_kategori', kategori);
            formData.append('status', status);
            
            const gambarFile = document.getElementById('addGambar').files[0];
            if (gambarFile) {
                formData.append('gambar', gambarFile);
            }
            
            fetch('article-actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    bootstrap.Modal.getInstance(document.getElementById('addArticleModal')).hide();
                    location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            });
        }

        function editArticle(id) {
            fetch(`article-actions.php?action=get&id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const article = data.data;
                    document.getElementById('editId').value = article.id_artikel;
                    document.getElementById('editJudul').value = article.judul;
                    document.getElementById('editIsi').value = article.konten;
                    document.getElementById('editKategori').value = article.id_kategori;
                    document.getElementById('editStatus').value = article.status;
                    
                    // Show current image if exists
                    const currentImageDiv = document.getElementById('currentImage');
                    if (article.gambar) {
                        currentImageDiv.innerHTML = `
                            <div class="mt-2">
                                <small class="text-muted">Gambar saat ini:</small><br>
                                <img src="../uploads/${article.gambar}" alt="Current image" style="max-width: 200px; max-height: 150px; object-fit: cover;" class="img-thumbnail">
                            </div>
                        `;
                    } else {
                        currentImageDiv.innerHTML = '<small class="text-muted">Tidak ada gambar</small>';
                    }
                    
                    const modal = new bootstrap.Modal(document.getElementById('editArticleModal'));
                    modal.show();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            });
        }

        function updateArticle() {
            const id = document.getElementById('editId').value;
            const judul = document.getElementById('editJudul').value.trim();
            const isi = document.getElementById('editIsi').value.trim();
            const kategori = document.getElementById('editKategori').value;
            const status = document.getElementById('editStatus').value;
            
            if (!judul || !isi) {
                alert('Judul dan isi artikel tidak boleh kosong');
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'edit');
            formData.append('id_artikel', id);
            formData.append('judul', judul);
            formData.append('isi', isi);
            formData.append('id_kategori', kategori);
            formData.append('status', status);
            
            const gambarFile = document.getElementById('editGambar').files[0];
            if (gambarFile) {
                formData.append('gambar', gambarFile);
            }
            
            fetch('article-actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    bootstrap.Modal.getInstance(document.getElementById('editArticleModal')).hide();
                    location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            });
        }

        function deleteArticle(id) {
            if (confirm('Yakin hapus artikel ini?')) {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('id_artikel', id);
                
                fetch('article-actions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan');
                });
            }
        }

        function showDetails(id) {
            const modal = new bootstrap.Modal(document.getElementById('detailsModal'));
            modal.show();
            
            document.getElementById('detailsContent').innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">Memuat data...</p>
                </div>
            `;
            
            fetch(`article-actions.php?action=get&id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const article = data.data;
                    
                    document.getElementById('detailsContent').innerHTML = `
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Informasi Artikel</h6>
                                <div class="card border-0 bg-light">
                                    <div class="card-body p-3">
                                        <h5 class="mb-2">${article.judul}</h5>
                                        <div class="mb-2">
                                            <span class="badge ${
                                                article.status === 'publish' ? 'bg-success' : 
                                                article.status === 'pending' ? 'bg-warning' :
                                                article.status === 'rejected' ? 'bg-danger' : 'bg-secondary'
                                            }">
                                                ${article.status.toUpperCase()}
                                            </span>
                                        </div>
                                        <p class="text-muted mb-2">Kategori: ${article.nama_kategori}</p>
                                        <p class="text-muted mb-2">Penulis: ${article.penulis}</p>
                                        <p class="text-muted mb-0">Tanggal: ${new Date(article.tanggal).toLocaleDateString('id-ID')}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Statistik</h6>
                                <div class="card border-0 bg-light">
                                    <div class="card-body p-3">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <h4 class="text-primary mb-0">${article.views || 0}</h4>
                                                <small class="text-muted">Views</small>
                                            </div>
                                            <div class="col-4">
                                                <h4 class="text-success mb-0">${article.total_likes || 0}</h4>
                                                <small class="text-muted">Likes</small>
                                            </div>
                                            <div class="col-4">
                                                <h4 class="text-info mb-0">${article.total_comments || 0}</h4>
                                                <small class="text-muted">Comments</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h6 class="text-muted mb-2">Isi Artikel</h6>
                            <div class="card border-0 bg-light">
                                <div class="card-body p-3" style="max-height: 200px; overflow-y: auto;">
                                    <p class="mb-0">${article.konten}</p>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    document.getElementById('detailsContent').innerHTML = `
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-circle text-danger" style="font-size: 3rem;"></i>
                            <p class="text-danger mt-2">${data.message}</p>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('detailsContent').innerHTML = `
                    <div class="text-center py-4">
                        <i class="fas fa-exclamation-circle text-danger" style="font-size: 3rem;"></i>
                        <p class="text-danger mt-2">Terjadi kesalahan saat memuat data</p>
                    </div>
                `;
            });
        }

        function acceptDetails() {
            bootstrap.Modal.getInstance(document.getElementById('detailsModal')).hide();
        }
        
        function approveArticle(id) {
            if (confirm('Approve artikel ini untuk dipublish?')) {
                const formData = new FormData();
                formData.append('action', 'approve');
                formData.append('id_artikel', id);
                
                fetch('article-actions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan');
                });
            }
        }
        
        function rejectArticle(id) {
            const reason = prompt('Alasan penolakan (opsional):');
            if (reason !== null) {
                const formData = new FormData();
                formData.append('action', 'reject');
                formData.append('id_artikel', id);
                formData.append('reason', reason || '');
                
                fetch('article-actions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan');
                });
            }
        }
    </script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('show');
        }
    </script>
</body>
</html>
