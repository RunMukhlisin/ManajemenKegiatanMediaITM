<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article->title) ?> - ITM CI Karya</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/artikel_detail.css') ?>" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav class="navbar navbar-expand-lg">
                <a class="navbar-brand logo" href="<?= base_url() ?>">
                    <span>●</span>ITMNews
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="background-color: #fff;">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav align-items-center">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url() ?>">HOME</a>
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
                        <li class="nav-item">
                            <!-- <a class="nav-link" href="<?= base_url('karya') ?>">KARYA</a> -->
                        </li>
                        <!-- <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                KATEGORI
                            </a>
                            <ul class="dropdown-menu">
                                <?php if (!empty($categories)): ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('home?category='.$cat['slug']) ?>">
                                                <?= htmlspecialchars($cat['name']) ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>

                                <?php else: ?>
                                    <li><a class="dropdown-item" href="#">Tidak ada kategori</a></li>
                                <?php endif; ?>
                            </ul>
                        </li> -->
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    <!-- Article Content -->
    <div class="article-container">
        <a href="<?= base_url() ?>" class="back-btn">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
            </svg>
            Kembali
        </a>

        <div class="article-category">
            <?= htmlspecialchars($article->category_name) ?>
        </div>

        <h1 class="article-title"><?= htmlspecialchars($article->title) ?></h1>

        <div class="article-meta">
            <span>📅 <?= format_date_indonesia($article->published_at) ?></span>
            <!-- <span>👁️ <?= number_format($article->views) ?> views</span> -->
            <span>✍️ <?= htmlspecialchars($article->author_name) ?></span>
        </div>

        <?php if (!empty($article->featured_image)): ?>
            <img src="<?= base_url($article->featured_image) ?>" alt="<?= htmlspecialchars($article->title) ?>" class="article-image">
        <?php endif; ?>

        <div class="article-content">
            <?= nl2br(htmlspecialchars($article->content)) ?>
        </div>

        <!-- Share Section -->
        <!-- <div class="share-section">
            <div class="share-title">Bagikan Artikel Ini:</div>
            <div class="share-buttons">
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()) ?>" target="_blank" class="share-btn facebook">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                    </svg>
                    Facebook
                </a>
                <a href="https://twitter.com/intent/tweet?url=<?= urlencode(current_url()) ?>&text=<?= urlencode($article->title) ?>" target="_blank" class="share-btn twitter">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z"/>
                    </svg>
                    Twitter
                </a>
                <a href="https://wa.me/?text=<?= urlencode($article->title . ' - ' . current_url()) ?>" target="_blank" class="share-btn whatsapp">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
                    </svg>
                    WhatsApp
                </a>
            </div>
        </div> -->

        <!-- Related Articles -->
        <?php if (!empty($related)): ?>
        <div class="related-articles">
            <h3 class="related-title">Artikel Terkait</h3>
           <?php foreach ($related as $rel): ?>
    <a href="<?= base_url('artikel/'.$rel['slug']) ?>" class="related-card">
        <div class="related-thumb">
            <img src="<?= base_url($rel['featured_image']) ?>">
        </div>
        <div class="related-info">
            <h4><?= htmlspecialchars($rel['title']) ?></h4>
            <div class="related-date">
                <?= date('d M Y', strtotime($rel['published_at'])) ?>
            </div>
        </div>
    </a>
<?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>