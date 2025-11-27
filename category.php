<?php include 'partials/header.php'; ?>

<?php
// Get category from URL parameter
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'prestasi';

// Define category titles and colors
$categories = [
    'prestasi' => ['title' => 'Prestasi', 'color' => 'cl12', 'icon' => 'zmdi-trophy'],
    'kegiatan' => ['title' => 'Kegiatan', 'color' => 'cl13', 'icon' => 'zmdi-calendar-note'],
    'opini' => ['title' => 'Opini', 'color' => 'cl14', 'icon' => 'zmdi-edit'],
    'informasi' => ['title' => 'Informasi', 'color' => 'cl17', 'icon' => 'zmdi-info-outline']
];
$current_category = $categories[$kategori] ?? $categories['prestasi'];
?>

<!-- Breadcrumb -->
<div class="container">
    <div class="bg0 flex-wr-sb-c p-rl-20 p-tb-8">
        <div class="f2-s-1 p-r-30 size-w-0 m-tb-6 flex-wr-s-c">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item active"><?php echo $current_category['title']; ?></li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<!-- Category Content -->
<section class="bg0 p-t-70 p-b-55">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <!-- Category Header -->
                <div class="how2 how2-cl1 flex-s-c m-b-35">
                    <h3 class="f1-m-2 <?php echo $current_category['color']; ?> tab01-title">
                        <i class="zmdi <?php echo $current_category['icon']; ?> m-r-10"></i>
                        <?php echo $current_category['title']; ?>
                    </h3>
                </div>

                <!-- Articles Grid -->
                <div class="row">
                    <?php
                    // Sample articles data - in real application, this would come from database
                    $sample_articles = [
                        [
                            'title' => 'Siswa SMK Juara Lomba Coding Nasional 2024',
                            'excerpt' => 'Tim programming sekolah berhasil meraih juara pertama dalam kompetisi coding tingkat nasional...',
                            'author' => 'Admin Sekolah',
                            'date' => 'Mar 18',
                            'image' => 'images/post-01.jpg',
                            'category' => 'Prestasi'
                        ],
                        [
                            'title' => 'Medali Emas Olimpiade Matematika Tingkat Kota',
                            'excerpt' => 'Prestasi membanggakan kembali diraih siswa kelas XI dalam olimpiade matematika...',
                            'author' => 'Guru Matematika',
                            'date' => 'Mar 17',
                            'image' => 'images/post-02.jpg',
                            'category' => 'Prestasi'
                        ],
                        [
                            'title' => 'Juara 1 Lomba Futsal Antar Sekolah',
                            'excerpt' => 'Tim futsal sekolah berhasil mengalahkan 15 sekolah lain dalam turnamen...',
                            'author' => 'Pelatih Olahraga',
                            'date' => 'Mar 16',
                            'image' => 'images/post-03.jpg',
                            'category' => 'Prestasi'
                        ],
                        [
                            'title' => 'Penampilan Terbaik Festival Seni Pelajar',
                            'excerpt' => 'Grup tari tradisional sekolah meraih penghargaan penampilan terbaik...',
                            'author' => 'Guru Seni',
                            'date' => 'Mar 15',
                            'image' => 'images/post-04.jpg',
                            'category' => 'Prestasi'
                        ]
                    ];

                    foreach($sample_articles as $index => $article):
                    ?>
                    <div class="col-sm-6 p-r-25 p-r-15-sr991">
                        <!-- Article Item -->
                        <div class="m-b-45">
                            <a href="blog-detail-01.php" class="wrap-pic-w hov1 trans-03">
                                <img src="<?php echo $article['image']; ?>" alt="<?php echo $article['title']; ?>">
                            </a>

                            <div class="p-t-16">
                                <h5 class="p-b-5">
                                    <a href="blog-detail-01.php" class="f1-m-3 cl2 hov-cl10 trans-03">
                                        <?php echo $article['title']; ?>
                                    </a>
                                </h5>

                                <p class="f1-s-1 cl6 p-b-18">
                                    <?php echo $article['excerpt']; ?>
                                </p>

                                <span class="cl8">
                                    <a href="#" class="f1-s-4 cl8 hov-cl10 trans-03">
                                        <?php echo $article['author']; ?>
                                    </a>

                                    <span class="f1-s-3 m-rl-3">
                                        -
                                    </span>

                                    <span class="f1-s-3">
                                        <?php echo $article['date']; ?>
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <div class="flex-wr-s-c m-rl--7 p-t-15">
                    <a href="#" class="flex-c-c pagi-item hov-btn1 trans-03 m-all-7 pagi-active">1</a>
                    <a href="#" class="flex-c-c pagi-item hov-btn1 trans-03 m-all-7">2</a>
                    <a href="#" class="flex-c-c pagi-item hov-btn1 trans-03 m-all-7">3</a>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-md-10 col-lg-4">
                <div class="p-l-10 p-rl-0-sr991 p-b-20">
                    <!-- Popular Posts -->
                    <div>
                        <div class="how2 how2-cl4 flex-s-c">
                            <h3 class="f1-m-2 cl3 tab01-title">
                                Artikel Terpopuler
                            </h3>
                        </div>

                        <ul class="p-t-35">
                            <li class="flex-wr-sb-s p-b-22">
                                <div class="size-a-8 flex-c-c borad-3 size-a-8 bg9 f1-m-4 cl0 m-b-6">
                                    1
                                </div>
                                <a href="#" class="size-w-3 f1-s-7 cl3 hov-cl10 trans-03">
                                    Siswa SMK Juara Lomba Coding Nasional 2024
                                </a>
                            </li>

                            <li class="flex-wr-sb-s p-b-22">
                                <div class="size-a-8 flex-c-c borad-3 size-a-8 bg9 f1-m-4 cl0 m-b-6">
                                    2
                                </div>
                                <a href="#" class="size-w-3 f1-s-7 cl3 hov-cl10 trans-03">
                                    Medali Emas Olimpiade Matematika
                                </a>
                            </li>

                            <li class="flex-wr-sb-s p-b-22">
                                <div class="size-a-8 flex-c-c borad-3 size-a-8 bg9 f1-m-4 cl0 m-b-6">
                                    3
                                </div>
                                <a href="#" class="size-w-3 f1-s-7 cl3 hov-cl10 trans-03">
                                    Juara 1 Lomba Futsal Antar Sekolah
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Categories -->
                    <div class="p-t-50">
                        <div class="how2 how2-cl4 flex-s-c">
                            <h3 class="f1-m-2 cl3 tab01-title">
                                Kategori Lainnya
                            </h3>
                        </div>

                        <ul class="p-t-35">
                            <?php foreach($categories as $key => $cat): ?>
                            <li class="flex-wr-sb-c p-b-20">
                                <a href="category.php?kategori=<?php echo $key; ?>" class="size-a-8 flex-c-c borad-3 size-a-8 bg1 fs-16 cl0 hov-cl0">
                                    <i class="zmdi <?php echo $cat['icon']; ?>"></i>
                                </a>

                                <div class="size-w-3 flex-wr-sb-c">
                                    <span class="f1-s-8 cl3 p-r-20">
                                        <?php echo $cat['title']; ?>
                                    </span>

                                    <a href="category.php?kategori=<?php echo $key; ?>" class="f1-s-9 text-uppercase cl3 hov-cl10 trans-03">
                                        12 Artikel
                                    </a>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>