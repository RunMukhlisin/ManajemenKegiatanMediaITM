
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karya <?= $jurusan_name ?> - ITMNews</title>
    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">


    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/karya.css') ?>">
</head>
<body>
    <!-- Header -->
    <header id="header" class="transparent">
        <div class="container">
            <nav class="navbar navbar-expand-lg">
                <a class="navbar-brand logo" href="<?= base_url() ?>">
                    <span>●</span>ITMNews
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav align-items-center">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url() ?>">BERITA</a>
                        </li>

                        <!-- Kategori -->
                        <!-- <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                KATEGORI
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item <?= empty($selected_category) ? 'active' : '' ?>"
                                    href="<?= base_url() ?>">
                                        Semua Kategori
                                    </a>
                                </li>
                                <?php if (!empty($categories)): ?>
                                    <?php foreach ($categories as $category): ?>
                                        <li>
                                            <a class="dropdown-item <?= isset($selected_category) && $selected_category == $category['slug'] ? 'active' : '' ?>"
                                            href="<?= base_url('?category=' . $category['slug']) ?>#latest-news">
                                                <?= htmlspecialchars($category['name']) ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </li> -->

                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('dokumentasi') ?>">DOKUMENTASI</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" 
                            href="https://pmb.itmnganjuk.ac.id/" 
                            target="_blank" 
                            rel="noopener noreferrer">
                                PENDAFTARAN
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('auth') ?>">LOGIN ADMIN</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1>Karya Mahasiswa</h1>
            <p><?= $jurusan_name ?></p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <?php if (empty($karya_list)): ?>
            <div class="empty-state text-center py-5">
                <h3>🎨 Belum Ada Karya</h3>
                <p>Belum ada karya yang dipublikasikan dari jurusan <strong><?= htmlspecialchars($jurusan_name) ?></strong>.</p>
                <a href="<?= base_url() ?>" class="btn btn-primary btn-lg">Kembali ke Beranda</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($karya_list as $item): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                        <div class="karya-card shadow-sm rounded"
                            onclick="window.location.href='<?= base_url('karya/detail/' . $item['id']) ?>'">

                            <div class="karya-image position-relative overflow-hidden rounded-top">
                                <img src="<?= base_url('uploads/student_works/images/' . $item['image']) ?>"
                                     alt="<?= htmlspecialchars($item['title']) ?>"
                                     class="img-fluid"
                                     loading="lazy"
                                     decoding="async"
                                     onerror="this.src='<?= base_url('uploads/placeholder.jpg') ?>'">

                                <div class="karya-overlay position-absolute top-0 start-0 w-100 h-100"></div>
                            </div>

                            <div class="karya-title p-3 text-center">
                                <h5 class="mb-0"><?= htmlspecialchars($item['title']) ?></h5>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="row justify-content-between align-items-start">
                <div class="col-lg-5 col-md-6 mb-4 mb-lg-0">
                    <h4 class="footer-title">ITM News</h4>
                    <p class="footer-text">
                        Platform resmi Institut Teknologi Mojosari Nganjuk yang menyajikan informasi terkini, agenda kampus, dokumentasi kegiatan dan karya mahasiswa.
                    </p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5 class="footer-subtitle">Program Studi</h5>
                    <ul class="footer-links">
                        <li><a href="https://si.itmnganjuk.ac.id/" target="_blank">Sistem Informasi</a></li>
                        <li><a href="https://pti.itmnganjuk.ac.id/" target="_blank">Pendidikan Teknologi Informasi</a></li>
                        <li><a href="https://ti.itmnganjuk.ac.id/" target="_blank">Teknik Industri</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-12">
                    <h5 class="footer-subtitle">Kontak</h5>
                    <div class="footer-contact">
                        <p><strong>Email:</strong> itmnganjuk@gmail.com</p>
                        <p><strong>Website:</strong> itmnganjuk.ac.id</p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> ITM News - Capstone Project. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>