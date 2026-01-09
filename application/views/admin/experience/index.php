<div class="container-fluid">


    <!-- Tombol Add -->
    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#addExperience">
        + Tambah Dokumentasi
    </button>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>No</th>
                        <th>Thumbnail</th>
                        <th>Judul</th>
                        <th>Tahun</th>
                        <th>Status</th>
                        <th>Urutan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php $i=1; foreach ($experiences as $exp): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><img src="<?= base_url($exp->thumbnail) ?>" width="80" class="rounded"></td>
                        <td><?= $exp->title ?></td>
                        <td><?= $exp->year ?></td>

                        <td>
                            <?= $exp->is_active
                                ? '<span class="badge badge-success">Aktif</span>'
                                : '<span class="badge badge-secondary">Nonaktif</span>' ?>
                        </td>

                        <td><?= $exp->display_order ?></td>

                        <td>
                            <button class="btn btn-warning btn-sm" data-toggle="modal"
                                data-target="#editExperience<?= $exp->id ?>">
                                Edit
                            </button>

                            <a href="<?= base_url('experiences/delete/'.$exp->id) ?>"
                               onclick="return confirm('Hapus pengalaman ini?')"
                               class="btn btn-danger btn-sm">
                               Hapus
                            </a>
                        </td>
                    </tr>

                    <?php $this->load->view('admin/experience/modal_edit', ['exp'=>$exp]) ?>

                <?php endforeach ?>
                </tbody>

            </table>
        </div>
    </div>

</div>

<?php $this->load->view('admin/experience/modal_add'); ?>
