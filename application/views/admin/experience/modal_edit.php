<div class="modal fade" id="editExperience<?= $exp->id ?>">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form action="<?= base_url('experiences/update/' . $exp->id) ?>" 
                  method="post" enctype="multipart/form-data">

                <div class="modal-header bg-warning">
                    <h5 class="modal-title text-white">Edit Pengalaman</h5>
                    <button class="close" data-dismiss="modal">×</button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="title" value="<?= $exp->title ?>" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4"><?= $exp->description ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Tahun</label>
                        <input type="text" name="year" value="<?= $exp->year ?>" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Urutan Tampilan</label>
                        <input type="number" name="display_order" value="<?= $exp->display_order ?>" class="form-control">
                    </div>

                    <label>Thumbnail Lama</label><br>
                    <img src="<?= base_url($exp->thumbnail) ?>" width="120" class="rounded mb-2">
                    
                    <div class="form-group mt-2">
                        <label>Ganti Thumbnail</label>
                        <input type="file" name="thumbnail" class="form-control-file">
                    </div>

                    <hr>

                    <h6>Foto Tambahan</h6>

                    <div class="row">
                        <?php 
                        $photos = $this->Experience_model->get_photos($exp->id);
                        foreach ($photos as $p): ?>
                        <div class="col-md-3 text-center mb-3">
                            <img src="<?= base_url($p->photo_url) ?>" 
                                 class="img-thumbnail" style="height:100px;object-fit:cover;">
                            <a href="<?= base_url('experiences/delete_photo/'.$p->id) ?>"
                               class="btn btn-danger btn-sm mt-2"
                               onclick="return confirm('Hapus foto ini?')">Hapus</a>
                        </div>
                        <?php endforeach ?>
                    </div>

                    <div class="form-group">
                        <label>Tambah Foto Baru (Multiple)</label>
                        <input type="file" name="photos[]" multiple class="form-control-file">
                    </div>

                    <hr>

                    <div class="form-group">
                        <input type="checkbox" name="is_active" <?= $exp->is_active ? 'checked':'' ?>>
                        Aktif
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-warning text-white">Update</button>
                </div>

            </form>

        </div>
    </div>
</div>
