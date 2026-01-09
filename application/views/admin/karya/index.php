<div class="container-fluid">

    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#addWorkModal">
        + Tambah Karya
    </button>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Jurusan</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php $no=1; foreach ($works as $w): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $w->title ?></td>
                        <td><?= ucwords(str_replace('-', ' ', $w->jurusan)) ?></td>
                        <td>
                            <?php if($w->image): ?>
                                <img src="<?= base_url('uploads/student_works/images/'.$w->image) ?>" width="70">
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-warning btn-sm"
                                    data-toggle="modal"
                                    data-target="#editWork<?= $w->id ?>">
                                Edit
                            </button>

                            <a href="<?= base_url('student_works/delete/'.$w->id) ?>"
                               onclick="return confirm('Hapus karya ini?')"
                               class="btn btn-danger btn-sm">
                                Hapus
                            </a>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="editWork<?= $w->id ?>">
                      <div class="modal-dialog modal-lg">
                        <div class="modal-content">

                          <form action="<?= base_url('student_works/update/'.$w->id) ?>" method="post" enctype="multipart/form-data">

                            <div class="modal-header">
                              <h5 class="modal-title">Edit Karya</h5>
                              <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>

                            <div class="modal-body">

                              <div class="form-group">
                                <label>Judul</label>
                                <input type="text" name="title" class="form-control" value="<?= $w->title ?>" required>
                              </div>

                              <div class="form-group">
                                <label>Deskripsi</label>
                                <textarea name="description" class="form-control" rows="4"><?= $w->description ?></textarea>
                              </div>

                              <div class="form-group">
                                <label>Jurusan</label>
                                <select name="jurusan" class="form-control">
                                  <option value="sistem-informasi" <?= $w->jurusan=='sistem-informasi'?'selected':'' ?>>Sistem Informasi</option>
                                  <option value="pendidikan-teknologi-informasi" <?= $w->jurusan=='pendidikan-teknologi-informasi'?'selected':'' ?>>PTI</option>
                                  <option value="teknik-industri" <?= $w->jurusan=='teknik-industri'?'selected':'' ?>>Teknik Industri</option>
                                </select>
                              </div>

                              <div class="form-group">
                                <label>Gambar (opsional)</label>
                                <input type="file" name="image" class="form-control">
                              </div>

                            </div>

                            <div class="modal-footer">
                              <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                              <button class="btn btn-primary">Update</button>
                            </div>

                          </form>

                        </div>
                      </div>
                    </div>

                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Add -->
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
            <select name="jurusan" class="form-control">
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
