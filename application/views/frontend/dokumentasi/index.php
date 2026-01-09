<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - ITMNews</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/dokumentasi.css') ?>" rel="stylesheet">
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
    <section class="page-header">
        <div class="container">
            <h1>Dokumentasi</h1>
            <p>Galeri dokumentasi kegiatan dan pengalaman mahasiswa ITM</p>
        </div>
    </section>

    <!-- Experience Grid -->
    <section class="dokumentasi-section">
        <div class="container">
            <?php if (!empty($experiences)): ?>
                <div class="experience-grid">
                    <?php foreach ($experiences as $exp): ?>
                        <a href="<?= base_url('dokumentasi/detail/'.$exp->id) ?>" class="experience-card">
                            <div class="experience-image">
                                <?php if (!empty($exp->thumbnail)): ?>
                                    <img src="<?= base_url($exp->thumbnail) ?>" alt="<?= htmlspecialchars($exp->title) ?>">
                                <?php else: ?>
                                    <img src="<?= base_url('assets/images/no-image.jpg') ?>" alt="No Image">
                                <?php endif; ?>
                                <div class="experience-overlay">
                                    <span class="experience-year"><?= $exp->year ?></span>
                                </div>
                            </div>
                            <div class="experience-info">
                                <h3><?= htmlspecialchars($exp->title) ?></h3>
                                <p><?= truncate_text(htmlspecialchars($exp->description), 100) ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <h3>Belum Ada Dokumentasi</h3>
                    <p>Dokumentasi akan ditampilkan di sini</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h4>ITM News</h4>
                    <p>Platform resmi Institut Teknologi Mojosari Nganjuk yang menyajikan informasi terkini, agenda kampus, dokumentasi kegiatan dan karya mahasiswa.</p>
                </div>
                <div class="col-md-3">
                    <h5>Program Studi</h5>
                    <ul class="footer-links">
                        <li><a href="https://si.itmnganjuk.ac.id/">Sistem Informasi</a></li>
                        <li><a href="https://pti.itmnganjuk.ac.id/">Pendidikan Teknologi Informasi</a></li>
                        <li><a href="https://ti.itmnganjuk.ac.id/">Teknik Industri</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Kontak</h5>
                    <p>Email: itmnganjuk@gmail.ac.id<br>
                    <!-- Telp: (021) 1234567</p> -->
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Capstone Project. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>