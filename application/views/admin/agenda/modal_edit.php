<div class="modal fade" id="editAgenda<?= $agenda->id ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form action="<?= base_url('agenda/update/'.$agenda->id) ?>" method="post">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Agenda</h5>
                    <button type="button" class="close" data-dismiss="modal">×</button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="title" value="<?= $agenda->title ?>" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control"><?= $agenda->description ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>Tanggal</label>
                            <input type="date" name="event_date" value="<?= $agenda->event_date ?>" class="form-control">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Waktu Mulai</label>
                            <input type="time" name="start_time" value="<?= $agenda->start_time ?>" class="form-control">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Waktu Selesai</label>
                            <input type="time" name="end_time" value="<?= $agenda->end_time ?>" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="location" value="<?= $agenda->location ?>" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Status</label><br>
                        <input type="checkbox" name="is_active" value="1"
                            <?= $agenda->is_active ? "checked" : "" ?>>
                        Aktif
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Update</button>
                </div>

            </form>

        </div>
    </div>
</div>
