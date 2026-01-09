<div class="modal fade" id="addWorkModal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <form action="<?= base_url('student_works/store') ?>" method="post" enctype="multipart/form-data">

        <div class="modal-header">
          <h5 class="modal-title">Tambah Karya</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">

          <div class="form-group">
            <label>Judul</label>
            <input type="text" name="title" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
          </div>

          <div class="form-group">
            <label>Jurusan</label>
            <select name="jurusan" class="form-control" required>
              <option value="">-- Pilih --</option>
              <option value="sistem-informasi">Sistem Informasi</option>
              <option value="pendidikan-teknologi-informasi">PTI</option>
              <option value="teknik-industri">Teknik Industri</option>
            </select>
          </div>

          <div class="form-group">
            <label>Gambar</label>
            <input type="file" name="image" class="form-control">
          </div>

        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button class="btn btn-primary">Simpan</button>
        </div>

      </form>

    </div>
  </div>
</div>
