<div class="modal fade" id="addExperience">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form action="<?= base_url('experiences/store') ?>" method="post" enctype="multipart/form-data">

                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white">Tambah Pengalaman</h5>
                    <button class="close" data-dismiss="modal">×</button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Tahun</label>
                        <input type="text" name="year" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Urutan Tampilan</label>
                        <input type="number" name="display_order" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Thumbnail</label>
                        <input type="file" name="thumbnail" class="form-control-file" required>
                    </div>

                    <div class="form-group">
                        <label>Foto Tambahan (Multiple)</label>
                        <input type="file" name="photos[]" multiple class="form-control-file">
                    </div>

                    <div class="form-group">
                        <input type="checkbox" name="is_active" checked> Aktif
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>
