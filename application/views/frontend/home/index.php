<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Portal Berita ITMNews' ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<!-- Header dengan class transparent by default -->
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

                    <!-- Kategori Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" 
                           href="#" 
                           role="button"
                           data-bs-toggle="dropdown" 
                           aria-expanded="false">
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
                    </li>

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

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1>FUTURE STARTS WITH ITM NEWS</h1>
                <button class="watch-btn">▶ PROFIL ITM</button>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<div class="container my-5">

    <!-- Hot News -->
    <section class="mb-5">
        <h2 class="section-title">Hot News</h2>
        <div class="hot-news-slider">
            <?php if (!empty($hotNews)): ?>
                <?php foreach ($hotNews as $hot): ?>
                    <a href="<?= base_url('artikel/' . $hot['slug']) ?>" style="text-decoration: none;">
                        <div class="hot-card">
                            <?php 
                            $image_path = !empty($hot['featured_image']) ? $hot['featured_image'] : 'assets/img/placeholder.jpg';
                            ?>
                            <img src="<?= base_url($image_path) ?>" 
                                 alt="<?= htmlspecialchars($hot['title']) ?>"
                                 onerror="this.src='<?= base_url('assets/img/placeholder.jpg') ?>'">
                            <div class="hot-overlay">
                                <span class="category-badge">
                                    <?= htmlspecialchars($hot['category_name'] ?? 'Berita') ?>
                                </span>
                                <h3><?= htmlspecialchars($hot['title']) ?></h3>
                                <p class="date"><?= format_date_indonesia($hot['published_at']) ?></p>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">Belum ada hot news.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Headline & Karya -->
    <div class="row mb-5">
        <!-- Headline News -->
        <div class="col-lg-8">
            <h2 class="section-title">Headline News</h2>
            <?php if ($headline): ?>
                <a href="<?= base_url('artikel/' . $headline['slug']) ?>" style="text-decoration: none;">
                    <div class="headline-featured">
                        <img src="<?= base_url(htmlspecialchars($headline['featured_image'])) ?>"
                             alt="<?= htmlspecialchars($headline['title']) ?>">
                        <div class="headline-overlay">
                            <h2><?= htmlspecialchars($headline['title']) ?></h2>
                            <p><?= truncate_text(htmlspecialchars($headline['excerpt']), 200) ?></p>
                            <div class="headline-date">
                                <?= format_date_indonesia($headline['published_at']) ?>
                            </div>
                        </div>
                    </div>
                </a>
            <?php endif; ?>
        </div>

        <!-- Karya Mahasiswa -->
        <div class="col-lg-4">
            <h2 class="section-title">Karya</h2>
            <?php
            $jurusanConfig = [
                'sistem-informasi' => [
                    'title' => 'Sistem Informasi',
                    'image' => 'assets/img/si.jpg'
                ],
                'pendidikan-teknologi-informasi' => [
                    'title' => 'Pendidikan Teknologi Informasi',
                    'image' => 'assets/img/pti.jpg'
                ],
                'teknik-industri' => [
                    'title' => 'Teknik Industri',
                    'image' => 'assets/img/ti.jpg'
                ]
            ];
            ?>
            <?php foreach ($jurusanList as $jurusan): ?>
                <?php
                    $judul = $jurusanConfig[$jurusan]['title'] ?? 'Jurusan';
                    $gambar = $jurusanConfig[$jurusan]['image'] ?? 'assets/img/placeholder.jpg';
                ?>
                <a href="<?= base_url('karya?jurusan=' . $jurusan) ?>" class="student-work-card">
                    <img src="<?= base_url($gambar) ?>" alt="<?= htmlspecialchars($judul) ?>">
                    <div class="student-work-overlay">
                        <h3><?= htmlspecialchars($judul) ?></h3>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Latest News & Agendas -->
    <div class="row" id="latest-news">
        <!-- Latest News -->
        <div class="col-lg-8">
            <h2 class="section-title">
                <?php if ($category_info): ?>
                    Latest News - <?= htmlspecialchars($category_info['name']) ?>
                    <a href="<?= base_url() ?>#latest-news"
                       style="font-size: 14px; margin-left: 10px; text-decoration: none; color: #666;">
                        (Reset Filter)
                    </a>
                <?php else: ?>
                    Latest News
                <?php endif; ?>
            </h2>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <?php if (empty($latestNews)): ?>
                        <div class="text-center py-5">
                            <h4>Tidak ada artikel</h4>
                            <p class="text-muted">
                                Belum ada artikel yang dipublikasikan dalam kategori ini.
                            </p>
                            <a href="<?= base_url() ?>#latest-news" class="btn btn-primary mt-3">
                                Lihat Semua Artikel
                            </a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($latestNews as $news): ?>
                            <a href="<?= base_url('artikel/' . $news['slug']) ?>"
                               style="text-decoration: none; color: inherit;">
                                <div class="news-item">
                                    <div class="news-thumb">
                                        <img src="<?= base_url(htmlspecialchars($news['featured_image'])) ?>"
                                             alt="<?= htmlspecialchars($news['title']) ?>">
                                    </div>
                                    <div class="news-info">
                                        <h3><?= htmlspecialchars($news['title']) ?></h3>
                                        <p><?= truncate_text(htmlspecialchars($news['excerpt']), 150) ?></p>
                                        <div class="news-meta">
                                            <span class="news-date">
                                                <?= format_date_indonesia($news['published_at']) ?>
                                            </span>
                                            <?php if ($news['category_name']): ?>
                                                <span class="news-tag">
                                                    <?= htmlspecialchars($news['category_name']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pagination -->
            <?php if ($total_articles > 4): ?>
                <nav class="mt-4">
                    <?= $pagination ?>
                </nav>
            <?php endif; ?>
        </div>

        <!-- Agendas -->
        <div class="col-lg-4">
            <h2 class="section-title">Agendas</h2>
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <?php if (empty($agendas)): ?>
                        <p class="text-center text-muted">
                            Tidak ada agenda yang tersedia saat ini.
                        </p>
                    <?php else: ?>
                        <?php foreach ($agendas as $agenda): ?>
                            <?php $eventDate = format_event_date($agenda['event_date']); ?>
                            <div class="agenda-item">
                                <div class="agenda-date">
                                    <span class="day"><?= $eventDate['day'] ?></span>
                                    <span class="month"><?= $eventDate['month'] ?></span>
                                </div>
                                <div class="agenda-info">
                                    <h4><?= htmlspecialchars($agenda['title']) ?></h4>
                                    <div class="agenda-time">
                                        <?= date('H:i', strtotime($agenda['start_time'])) ?> -
                                        <?= date('H:i', strtotime($agenda['end_time'])) ?>
                                    </div>
                                    <div class="agenda-location">
                                        <?= htmlspecialchars($agenda['location']) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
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

<!-- Bootstrap JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Header Scroll Effect -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const header = document.getElementById('header');
    
    function handleScroll() {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
            header.classList.remove('transparent');
        } else {
            header.classList.remove('scrolled');
            header.classList.add('transparent');
        }
    }
    
    // Initial check
    handleScroll();
    
    // Listen to scroll events
    window.addEventListener('scroll', handleScroll);
});
</script>
</body>
</html>