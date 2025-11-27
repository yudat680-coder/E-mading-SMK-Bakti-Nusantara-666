<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}


$user_stmt = $pdo->prepare("SELECT nama, avatar FROM users WHERE id_user = ?");
$user_stmt->execute([$_SESSION['user_id']]);
$user = $user_stmt->fetch();

$page_title = 'Kelola Kategori';


$categories = $pdo->query("
    SELECT k.*, COUNT(a.id_artikel) as total_articles
    FROM kategori k 
    LEFT JOIN artikel a ON k.id_kategori = a.id_kategori 
    GROUP BY k.id_kategori
    ORDER BY k.nama_kategori ASC
")->fetchAll();

$total_categories = count($categories);
$total_articles = array_sum(array_column($categories, 'total_articles'));
$active_categories = count(array_filter($categories, fn($c) => $c['total_articles'] > 0));
$empty_categories = $total_categories - $active_categories;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | E-Mading</title>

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
                <a href="articles.php" class="nav-link">
                    <i class="fas fa-newspaper"></i>Kelola Artikel
                </a>
            </div>
            <div class="nav-item">
                <a href="categories.php" class="nav-link active">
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
        <div class="header-title">Kelola Kategori</div>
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
            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                                    <i class="text-primary fas fa-tag fa-lg"></i>
                                </div>
                                <div>
                                    <h4 class="mb-1"><?php echo $total_categories; ?></h4>
                                    <p class="mb-0 text-muted">Total Kategori</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                                    <i class="text-success fas fa-file-text fa-lg"></i>
                                </div>
                                <div>
                                    <h4 class="mb-1"><?php echo $total_articles; ?></h4>
                                    <p class="mb-0 text-muted">Total Artikel</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3">
                                    <i class="text-info fas fa-check-double fa-lg"></i>
                                </div>
                                <div>
                                    <h4 class="mb-1"><?php echo $active_categories; ?></h4>
                                    <p class="mb-0 text-muted">Aktif</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3">
                                    <i class="text-warning fas fa-exclamation-triangle fa-lg"></i>
                                </div>
                                <div>
                                    <h4 class="mb-1"><?php echo $empty_categories; ?></h4>
                                    <p class="mb-0 text-muted">Kosong</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content: Table + Form Sidebar -->
            <div class="row g-4">
                <!-- Category List -->
                <div class="col-xl-8">
                    <div class="card">
                        <div class="card-header">
                            <h5>Daftar Kategori</h5>
                            <div class="card-header-right">
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                                    <i class="fas fa-plus"></i> Tambah Kategori
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nama Kategori</th>
                                            <th>Total Artikel</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($categories)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4">
                                                <i class="fas fa-folder f-40 text-muted mb-3 d-block"></i>
                                                <p class="text-muted">Belum ada kategori</p>
                                            </td>
                                        </tr>
                                        <?php else: ?>
                                        <?php foreach($categories as $category): ?>
                                        <tr>
                                            <td><?php echo $category['id_kategori']; ?></td>
                                            <td>
                                                <h6 class="mb-1"><?php echo htmlspecialchars($category['nama_kategori']); ?></h6>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary text-white">
                                                    <?php echo $category['total_articles']; ?> artikel
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <button class="btn btn-sm btn-primary me-1" title="Details"
                                                    onclick="showDetails(<?php echo $category['id_kategori']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-info me-1" title="Edit"
                                                    onclick="editCategory(<?php echo $category['id_kategori']; ?>, '<?php echo addslashes(htmlspecialchars($category['nama_kategori'])); ?>', '<?php echo $category['icon'] ?? 'zmdi-tag'; ?>', '<?php echo $category['color'] ?? 'cl12'; ?>')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <?php if($category['total_articles'] == 0): ?>
                                                <button class="btn btn-sm btn-danger" title="Hapus"
                                                    onclick="deleteCategory(<?php echo $category['id_kategori']; ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                <?php endif; ?>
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

                <!-- Add Category & Stats -->
                <div class="col-xl-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Tambah Kategori</h5>
                        </div>
                        <div class="card-body">
                            <form id="categoryForm">
                                <div class="mb-3">
                                    <label class="form-label">Nama Kategori</label>
                                    <input type="text" class="form-control" id="categoryName" placeholder="Masukkan nama kategori" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Icon</label>
                                    <select class="form-control" id="categoryIcon">
                                        <option value="zmdi-tag">Tag</option>
                                        <option value="zmdi-trophy">Trophy</option>
                                        <option value="zmdi-calendar-note">Calendar</option>
                                        <option value="zmdi-edit">Edit</option>
                                        <option value="zmdi-info-outline">Info</option>
                                        <option value="zmdi-collection-text">Collection</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Color</label>
                                    <select class="form-control" id="categoryColor">
                                        <option value="cl12">Blue</option>
                                        <option value="cl13">Green</option>
                                        <option value="cl14">Orange</option>
                                        <option value="cl17">Purple</option>
                                        <option value="cl18">Red</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-plus me-1"></i> Tambah Kategori
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5>Statistik Singkat</h5>
                        </div>
                        <div class="card-body p-3">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Total Kategori</span>
                                    <span class="badge bg-primary rounded-pill"><?php echo $total_categories; ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Total Artikel</span>
                                    <span class="badge bg-success rounded-pill"><?php echo $total_articles; ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Kategori Aktif</span>
                                    <span class="badge bg-info rounded-pill"><?php echo $active_categories; ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Kategori Kosong</span>
                                    <span class="badge bg-warning text-dark rounded-pill"><?php echo $empty_categories; ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="modalCategoryForm">
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" class="form-control" id="modalCategoryName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Icon</label>
                            <select class="form-control" id="modalCategoryIcon">
                                <option value="zmdi-tag">Tag</option>
                                <option value="zmdi-trophy">Trophy</option>
                                <option value="zmdi-calendar-note">Calendar</option>
                                <option value="zmdi-edit">Edit</option>
                                <option value="zmdi-info-outline">Info</option>
                                <option value="zmdi-collection-text">Collection</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Color</label>
                            <select class="form-control" id="modalCategoryColor">
                                <option value="cl12">Blue</option>
                                <option value="cl13">Green</option>
                                <option value="cl14">Orange</option>
                                <option value="cl17">Purple</option>
                                <option value="cl18">Red</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editCategoryForm">
                        <input type="hidden" id="editCategoryId">
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" class="form-control" id="editCategoryName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Icon</label>
                            <select class="form-control" id="editCategoryIcon">
                                <option value="zmdi-tag">Tag</option>
                                <option value="zmdi-trophy">Trophy</option>
                                <option value="zmdi-calendar-note">Calendar</option>
                                <option value="zmdi-edit">Edit</option>
                                <option value="zmdi-info-outline">Info</option>
                                <option value="zmdi-collection-text">Collection</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Color</label>
                            <select class="form-control" id="editCategoryColor">
                                <option value="cl12">Blue</option>
                                <option value="cl13">Green</option>
                                <option value="cl14">Orange</option>
                                <option value="cl17">Purple</option>
                                <option value="cl18">Red</option>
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
                    <h5 class="modal-title text-white">Detail Kategori</h5>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Force remove loader if present -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const loader = document.querySelector('.loader-bg');
            if (loader) loader.remove();
        });

        // Form handling
        document.getElementById('categoryForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            addCategory();
        });

        document.getElementById('modalCategoryForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            addCategoryModal();
        });

        document.getElementById('editCategoryForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            updateCategory();
        });

        function addCategory() {
            const name = document.getElementById('categoryName').value.trim();
            const icon = document.getElementById('categoryIcon').value;
            const color = document.getElementById('categoryColor').value;
            
            if (!name) {
                alert('Nama kategori tidak boleh kosong');
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'add');
            formData.append('nama_kategori', name);
            formData.append('icon', icon);
            formData.append('color', color);
            
            fetch('category-actions.php', {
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

        function addCategoryModal() {
            const name = document.getElementById('modalCategoryName').value.trim();
            const icon = document.getElementById('modalCategoryIcon').value;
            const color = document.getElementById('modalCategoryColor').value;
            
            if (!name) {
                alert('Nama kategori tidak boleh kosong');
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'add');
            formData.append('nama_kategori', name);
            formData.append('icon', icon);
            formData.append('color', color);
            
            fetch('category-actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    bootstrap.Modal.getInstance(document.getElementById('addCategoryModal')).hide();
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

        function editCategory(id, name, icon, color) {
            document.getElementById('editCategoryId').value = id;
            document.getElementById('editCategoryName').value = name;
            document.getElementById('editCategoryIcon').value = icon || 'zmdi-tag';
            document.getElementById('editCategoryColor').value = color || 'cl12';
            
            const modal = new bootstrap.Modal(document.getElementById('editCategoryModal'));
            modal.show();
        }

        function updateCategory() {
            const id = document.getElementById('editCategoryId').value;
            const name = document.getElementById('editCategoryName').value.trim();
            const icon = document.getElementById('editCategoryIcon').value;
            const color = document.getElementById('editCategoryColor').value;
            
            if (!name) {
                alert('Nama kategori tidak boleh kosong');
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'edit');
            formData.append('id_kategori', id);
            formData.append('nama_kategori', name);
            formData.append('icon', icon);
            formData.append('color', color);
            
            fetch('category-actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    bootstrap.Modal.getInstance(document.getElementById('editCategoryModal')).hide();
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

        function deleteCategory(id) {
            if (confirm('Yakin hapus kategori ini? Kategori dengan artikel tidak bisa dihapus.')) {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('id_kategori', id);
                
                fetch('category-actions.php', {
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
            
            // Reset content
            document.getElementById('detailsContent').innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">Memuat data...</p>
                </div>
            `;
            
            // Fetch category details
            fetch(`category-actions.php?action=get&id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const category = data.data;
                    const articles = category.article_titles ? category.article_titles.split('|') : [];
                    
                    document.getElementById('detailsContent').innerHTML = `
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Informasi Kategori</h6>
                                <div class="card border-0 bg-light">
                                    <div class="card-body p-3">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="avtar avtar-s bg-primary me-3">
                                                <i class="${category.icon || 'zmdi-tag'}"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-0">${category.nama_kategori}</h5>
                                                <small class="text-muted">ID: ${category.id_kategori}</small>
                                            </div>
                                        </div>
                                        <div class="row text-center">
                                            <div class="col-6">
                                                <h4 class="text-primary mb-0">${category.total_articles}</h4>
                                                <small class="text-muted">Total Artikel</small>
                                            </div>
                                            <div class="col-6">
                                                <h4 class="text-success mb-0">${category.color || 'cl12'}</h4>
                                                <small class="text-muted">Color Code</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Artikel dalam Kategori</h6>
                                <div class="card border-0 bg-light" style="max-height: 200px; overflow-y: auto;">
                                    <div class="card-body p-3">
                                        ${articles.length > 0 ? 
                                            articles.map((title, index) => `
                                                <div class="d-flex align-items-center mb-2">
                                                    <span class="badge bg-primary me-2">${index + 1}</span>
                                                    <small>${title}</small>
                                                </div>
                                            `).join('') : 
                                            '<p class="text-muted text-center mb-0">Belum ada artikel dalam kategori ini</p>'
                                        }
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 p-3 bg-light rounded">
                            <p class="mb-2 text-muted">Kategori ini ${category.total_articles > 0 ? 'memiliki' : 'belum memiliki'} artikel. ${category.total_articles > 0 ? 'Kategori dengan artikel tidak dapat dihapus.' : 'Kategori kosong dapat dihapus jika diperlukan.'}</p>
                            <small class="text-muted">Icon: ${category.icon || 'zmdi-tag'} | Color: ${category.color || 'cl12'}</small>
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
    </script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('show');
        }
    </script>
</body>
</html>
