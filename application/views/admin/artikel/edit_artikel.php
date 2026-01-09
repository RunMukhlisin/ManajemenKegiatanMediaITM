<!-- Modal Edit Artikel -->
<div class="modal fade" id="editModal<?= $artikel->id ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">Edit Artikel</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <!-- PERBAIKAN: Ubah action URL ke admin/artikel -->
            <form action="<?= base_url('admin/artikel/update/'.$artikel->id); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">

                    <!-- Judul -->
                    <div class="form-group">
                        <label>Judul Artikel <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($artikel->title) ?>" required>
                    </div>

                    <!-- Slug -->
                    <div class="form-group">
                        <label>Slug</label>
                        <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($artikel->slug) ?>" readonly>
                        <small class="text-muted">Otomatis terisi dari judul</small>
                    </div>

                    <!-- Kutipan / Excerpt -->
                    <div class="form-group">
                        <label>Kutipan / Ringkasan <span class="text-danger">*</span></label>
                        <textarea name="excerpt" class="form-control" rows="3" required><?= htmlspecialchars($artikel->excerpt) ?></textarea>
                    </div>

                    <!-- Dropdown Kategori -->
                    <div class="form-group">
                        <label>Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>

                            <?php foreach ($categories as $cat): ?>
                                <?php 
                                // PERBAIKAN: Handle both array and object
                                $cat_id = is_object($cat) ? $cat->id : $cat['id'];
                                $cat_name = is_object($cat) ? $cat->name : $cat['name'];
                                $selected = ($cat_id == $artikel->category_id) ? 'selected' : '';
                                ?>
                                <option value="<?= $cat_id ?>" <?= $selected ?>>
                                    <?= htmlspecialchars($cat_name) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <!-- Isi Artikel -->
                    <div class="form-group">
                        <label>Isi Artikel <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="6" required><?= htmlspecialchars($artikel->content) ?></textarea>
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                        <label>Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="draft" <?= ($artikel->status == 'draft') ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= ($artikel->status == 'published') ? 'selected' : '' ?>>Published</option>
                        </select>
                    </div>

                    <!-- Hot News / Headline -->
                    <div class="form-group">
                        <label>Penandaan Khusus</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   name="is_hot_news" 
                                   value="1"
                                   <?= ($artikel->is_hot_news == 1) ? 'checked' : '' ?>>
                            <label class="form-check-label">
                                <i class="fas fa-fire text-danger"></i> Hot News
                            </label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   name="is_headline" 
                                   value="1"
                                   <?= ($artikel->is_headline == 1) ? 'checked' : '' ?>>
                            <label class="form-check-label">
                                <i class="fas fa-star text-warning"></i> Headline
                            </label>
                        </div>
                    </div>

                    <!-- Gambar saat ini -->
                    <?php if (!empty($artikel->featured_image)): ?>
                    <div class="form-group">
                        <label>Gambar Saat Ini:</label><br>
                        <img src="<?= base_url($artikel->featured_image) ?>" 
                             alt="Featured Image" 
                             style="max-width: 200px; max-height: 150px; object-fit: cover;"
                             class="img-thumbnail">
                    </div>
                    <?php endif; ?>

                    <!-- UPLOAD GAMBAR BARU -->
                    <div class="form-group">
                        <label>Upload Gambar Baru (Opsional)</label>
                        <input type="file" 
                               name="featured_image" 
                               class="form-control"
                               accept="image/jpeg,image/jpg,image/png,image/gif">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar. Format: JPG, PNG, GIF. Max 2MB</small>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">Update Artikel</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>

            </form>

        </div>
    </div>
</div>