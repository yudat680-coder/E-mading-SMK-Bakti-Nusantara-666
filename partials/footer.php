    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <h5>E-Mading Digital</h5>
                    <p>Platform digital untuk berbagi informasi, prestasi, dan karya siswa. Mari bersama membangun komunitas sekolah yang lebih informatif dan kreatif.</p>
                </div>
                
                <div class="col-lg-2">
                    <h5>Menu</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>index.php">Beranda</a></li>
                        <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>about.php">Tentang</a></li>
                        <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>contact.php">Kontak</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3">
                    <h5>Kategori</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>prestasi.php">Prestasi</a></li>
                        <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>kegiatan.php">Kegiatan</a></li>
                        <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>opini.php">Opini</a></li>
                        <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>informasi.php">Informasi</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3">
                    <h5>Akun</h5>
                    <ul class="list-unstyled">
                        <?php if(isset($_SESSION['user_id']) && isset($_SESSION['user_role'])): ?>
                            <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?><?php echo htmlspecialchars($_SESSION['user_role']); ?>/dashboard.php">Dashboard</a></li>
                            <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>logout.php">Logout</a></li>
                        <?php else: ?>
                            <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>login.php">Login</a></li>
                            <li><a href="<?php echo isset($base_url) ? $base_url : ''; ?>register.php">Daftar</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> E-Mading Digital. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>