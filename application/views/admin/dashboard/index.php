<div class="container-fluid">

<!-- ===================== -->
<!-- STAT CARD -->
<!-- ===================== -->
<div class="row mb-4">

    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $total_artikel ?></h3>
                <p>Jumlah Artikel</p>
            </div>
            <div class="icon">
                <i class="fas fa-newspaper"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $si ?></h3>
                <p>Karya Sistem Informasi</p>
            </div>
            <div class="icon">
                <i class="fas fa-laptop-code"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= $pti ?></h3>
                <p>Karya Pendidikan TI</p>
            </div>
            <div class="icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?= $ti ?></h3>
                <p>Karya Teknik Industri</p>
            </div>
            <div class="icon">
                <i class="fas fa-cogs"></i>
            </div>
        </div>
    </div>

</div>



    <!-- ===================== -->
    <!-- CONTENT -->
    <!-- ===================== -->
    <div class="row">

        <!-- KIRI : ARTIKEL -->
        <div class="col-md-8 d-flex">
            <div class="card shadow-sm mb-4 flex-fill">
                <div class="card-body">
                    <h5 class="mb-3">Artikel Terbaru</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="bg-dark text-white">
                                <tr>
                                    <th width="50">ID</th>
                                    <th>Judul</th>
                                    <th width="120">Kategori</th>
                                    <th width="120">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($articles as $a): ?>
                                <tr>
                                    <td><?= $a->id ?></td>
                                    <td><?= $a->title ?></td>
                                    <td><?= $a->category_name ?></td>
                                    <td>
                                        <?= $a->status == 'published'
                                            ? '<span class="badge badge-success">Published</span>'
                                            : '<span class="badge badge-secondary">Draft</span>' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        <!-- KANAN : KATEGORI + AGENDA -->
        <div class="col-md-4 d-flex flex-column">

            <!-- KATEGORI -->
            <div class="card shadow-sm mb-4 flex-fill">
                <div class="card-body">
                    <h5 class="mb-3">Kategori</h5>

                    <table class="table table-bordered table-striped mb-0">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>Nama Kategori</th>
                                <th class="text-center" width="90">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($category_stats as $c): ?>
                            <tr>
                                <td><?= $c->name ?></td>
                                <td class="text-center">
                                    <span class="badge badge-info"><?= $c->total ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>

                </div>
            </div>

            <!-- AGENDA TERDEKAT -->
            <div class="card shadow-sm flex-fill">
                <div class="card-body">
                    <h5 class="mb-3">Agenda Terdekat</h5>

                    <table class="table table-bordered table-striped mb-0">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>Nama</th>
                                <th width="80">Bulan</th>
                                <th width="80">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($agendas)): ?>
                                <?php foreach ($agendas as $ag): ?>
                                    <tr>
                                        <td><?= $ag->title ?></td>
                                        <td><?= date('M', strtotime($ag->event_date)) ?></td>
                                        <td><?= date('d', strtotime($ag->event_date)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        Belum ada agenda
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                </div>
            </div>

        </div>

    </div>

</div>
