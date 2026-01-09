<div class="container-fluid">

    <!-- <h4 class="mb-3"><?= $title ?></h4> -->

    <!-- Tombol Tambah -->
    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#addAgendaModal">
        + Tambah Agenda
    </button>

    <!-- Tabel Agenda -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php $no=1; foreach ($agendas as $agenda): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $agenda->title ?></td>

                        <td><?= date('d M Y', strtotime($agenda->event_date)) ?></td>

                        <td><?= $agenda->start_time ?> - <?= $agenda->end_time ?></td>

                        <td><?= $agenda->location ?></td>

                        <td>
                            <?= $agenda->is_active ? 
                                '<span class="badge badge-success">Aktif</span>' : 
                                '<span class="badge badge-secondary">Tidak Aktif</span>' ?>
                        </td>

                        <td>
                            <!-- Tombol Edit -->
                            <button class="btn btn-warning btn-sm"
                                data-toggle="modal"
                                data-target="#editAgenda<?= $agenda->id ?>">
                                Edit
                            </button>

                            <!-- Tombol Hapus -->
                            <a href="<?= base_url('agenda/delete/'.$agenda->id) ?>"
                               onclick="return confirm('Hapus agenda ini?')"
                               class="btn btn-danger btn-sm">
                               Hapus
                            </a>
                        </td>
                    </tr>

                    <?php $this->load->view('admin/agenda/modal_edit', ['agenda' => $agenda]); ?>

                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<?php $this->load->view('admin/agenda/modal_add'); ?>
