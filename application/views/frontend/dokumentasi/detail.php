<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($experience->title) ?> - ITM CI Karya</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Lightbox CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/dokumentasi.css') ?>" rel="stylesheet">
    
    <style>
        /* Additional inline styles for perfect masonry */
        .photo-gallery {
            column-count: 3;
            column-gap: 20px;
        }
        
        .photo-gallery a {
            display: inline-block;
            width: 100%;
            margin-bottom: 20px;
            break-inside: avoid;
            page-break-inside: avoid;
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .photo-gallery a::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0);
            transition: background 0.3s ease;
            z-index: 1;
            border-radius: 12px;
        }
        
        .photo-gallery a:hover::before {
            background: rgba(0,0,0,0.1);
        }
        
        .photo-gallery a:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }
        
        .photo-gallery img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 12px;
            transition: transform 0.5s ease;
        }
        
        .photo-gallery a:hover img {
            transform: scale(1.05);
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .photo-gallery {
                column-count: 2;
                column-gap: 15px;
            }
        }
        
        @media (max-width: 768px) {
            .photo-gallery {
                column-count: 1;
            }
            
            .photo-gallery a {
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>

    <!-- Detail Content -->
    <section class="detail-section">
        <div class="container">
            <!-- Back Button -->
            <a href="<?= base_url('dokumentasi') ?>" class="back-btn">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                </svg>
                Kembali ke Dokumentasi
            </a>

            <div class="detail-header">
    <h1 class="detail-title">
        <?= htmlspecialchars($experience->title) ?>
        <span class="badge-year-inline"><?= htmlspecialchars($experience->year) ?></span>
    </h1>

    <p><?= nl2br(htmlspecialchars($experience->description)) ?></p>
</div>

            <!-- Photo Gallery - Masonry Layout -->
            <?php if (!empty($photos)): ?>
                <div class="photo-gallery">
                    <?php foreach ($photos as $photo): ?>
                        <a href="<?= base_url($photo->photo_url) ?>" 
                           data-lightbox="experience-gallery" 
                           data-title="<?= htmlspecialchars($experience->title) ?>">
                            <img src="<?= base_url($photo->photo_url) ?>" 
                                 alt="<?= htmlspecialchars($experience->title) ?>"
                                 loading="lazy">
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <h3>Tidak Ada Foto</h3>
                    <p>Belum ada foto dokumentasi untuk pengalaman ini.</p>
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

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Lightbox JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    
    <script>
        // Lightbox options
        lightbox.option({
            'resizeDuration': 200,
            'wrapAround': true,
            'albumLabel': "Foto %1 dari %2",
            'fadeDuration': 300,
            'imageFadeDuration': 300
        });
    </script>
</body>
</html>