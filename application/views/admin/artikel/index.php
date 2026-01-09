<!-- Flash Messages -->
<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php endif; ?>

<div class="container-fluid">

    <!-- Tombol Tambah -->
    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalTambahArtikel">
        + Tambah Artikel
    </button>

    <!-- Tabel Artikel -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Hot News</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($artikel)): ?>
                    <?php $no = 1; foreach($artikel as $art): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        
                        <!-- Gambar -->
                        <td class="text-center">
                            <?php if (!empty($art->featured_image)): ?>
                                <img src="<?= base_url($art->featured_image) ?>"
                                    style="width:80px; height:80px; object-fit:cover; border-radius:6px;"
                                    onerror="this.src='https://via.placeholder.com/80x80/cccccc/666666?text=No+Image'">
                            <?php else: ?>
                                <img src="<?= base_url('assets/img/logonews.jpg') ?>">
                            <?php endif; ?>
                        </td>
                        
                        <!-- Judul -->
                        <td><?= htmlspecialchars($art->title) ?></td>
                        
                        <!-- Kategori -->
                        <td><?= htmlspecialchars($art->category_name ?? 'Tidak ada') ?></td>
                        
                        <!-- Status -->
                        <td>
                            <?= $art->status == 'published' ? 
                                '<span class="badge badge-success">Published</span>' : 
                                '<span class="badge badge-warning">Draft</span>' ?>
                        </td>
                        
                        <!-- Hot News -->
                        <td class="text-center">
                            <?= $art->is_hot_news == 1 ? 
                                '<span class="badge badge-danger">🔥 Hot</span>' : 
                                '<span class="badge badge-secondary">-</span>' ?>
                        </td>
                        
                        <!-- Aksi -->
                        <td>
                            <!-- Tombol Edit -->
                            <button class="btn btn-warning btn-sm"
                                data-toggle="modal"
                                data-target="#editModal<?= $art->id ?>">
                                Edit
                            </button>

                            <!-- Tombol Hapus -->
                            <a href="<?= base_url('admin/artikel/delete/'.$art->id) ?>"
                               onclick="return confirm('Hapus artikel ini?')"
                               class="btn btn-danger btn-sm">
                               Hapus
                            </a>
                        </td>
                    </tr>

                    <!-- Load Modal Edit -->
                    <?php $this->load->view('admin/artikel/edit_artikel', ['artikel' => $art, 'categories' => $categories]); ?>

                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada artikel
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ==================== MODAL TAMBAH ARTIKEL ==================== -->
<div class="modal fade" id="modalTambahArtikel" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Artikel Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form action="<?= base_url('admin/artikel/store'); ?>" method="post" enctype="multipart/form-data">

                <div class="modal-body">

                    <!-- Judul -->
                    <div class="form-group">
                        <label>Judul Artikel <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control" required>
                    </div>

                    <!-- Slug otomatis -->
                    <div class="form-group">
                        <label>Slug</label>
                        <input type="text" name="slug" id="slug" class="form-control" readonly>
                        <small class="text-muted">Otomatis terisi dari judul</small>
                    </div>

                    <!-- Kutipan / Excerpt -->
                    <div class="form-group">
                        <label>Kutipan / Ringkasan <span class="text-danger">*</span></label>
                        <textarea name="excerpt" class="form-control" rows="3" required></textarea>
                        <small class="text-muted">Ringkasan singkat artikel</small>
                    </div>

                    <!-- Dropdown Kategori -->
                    <div class="form-group">
                        <label>Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $kategori): ?>
                                    <option value="<?= is_object($kategori) ? $kategori->id : $kategori['id'] ?>">
                                        <?= htmlspecialchars(is_object($kategori) ? $kategori->name : $kategori['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- Isi Artikel -->
                    <div class="form-group">
                        <label>Isi Artikel <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="6" required></textarea>
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                        <label>Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>

                    <!-- Penulis (Hidden) -->
                    <input type="hidden" name="author_name" value="<?= $this->session->userdata('name') ?? 'Admin' ?>">

                    <!-- Upload Gambar -->
                    <div class="form-group">
                        <label>Upload Gambar Featured <span class="text-danger">*</span></label>
                        <input type="file" 
                               name="featured_image" 
                               id="featured_image"
                               class="form-control" 
                               accept="image/jpeg,image/jpg,image/png,image/gif"
                               required>
                        <small class="text-muted">Format: JPG, JPEG, PNG, GIF. Maksimal 2MB</small>
                        
                        <!-- Preview Image -->
                        <div id="imagePreview" style="margin-top:10px; display:none;">
                            <img id="preview" src="" 
                                 style="max-width:100%; max-height:200px; border:1px solid #ddd; padding:5px; border-radius:5px;">
                        </div>
                    </div>

                    <!-- Hot News / Headline -->
                    <div class="form-group">
                        <label>Penandaan Khusus</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   name="is_hot_news" 
                                   id="is_hot_news" 
                                   value="1"
                                   checked>
                            <label class="form-check-label" for="is_hot_news">
                                <i class="fas fa-fire text-danger"></i> Hot News
                            </label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   name="is_headline" 
                                   id="is_headline" 
                                   value="1">
                            <label class="form-check-label" for="is_headline">
                                <i class="fas fa-star text-warning"></i> Headline
                            </label>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan Artikel</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- ==================== JAVASCRIPT ==================== -->
<script>
// Auto generate slug dari title
document.getElementById('title').addEventListener('input', function() {
    let slug = this.value
        .toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .replace(/^-+|-+$/g, '');
    document.getElementById('slug').value = slug;
});

// Preview gambar sebelum upload
document.getElementById('featured_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('preview');
    
    if (file) {
        // Validasi ukuran (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file terlalu besar! Maksimal 2MB');
            this.value = '';
            preview.style.display = 'none';
            return;
        }
        
        // Validasi tipe file
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            alert('Format file tidak valid! Gunakan JPG, PNG, atau GIF');
            this.value = '';
            preview.style.display = 'none';
            return;
        }
        
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
});

// Auto hide alert setelah 5 detik
setTimeout(function() {
    $('.alert').fadeOut('slow');
}, 5000);
</script>