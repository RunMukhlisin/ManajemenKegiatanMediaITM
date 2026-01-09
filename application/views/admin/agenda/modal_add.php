<div class="modal fade" id="addAgendaModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form action="<?= base_url('agenda/store') ?>" method="post">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Agenda</h5>
                    <button type="button" class="close" data-dismiss="modal">×</button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Judul Agenda</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" rows="4" class="form-control"></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>Tanggal</label>
                            <input type="date" name="event_date" class="form-control" required>
                        </div>

                        <div class="form-group col-md-4">
                            <label>Waktu Mulai</label>
                            <input type="time" name="start_time" class="form-control" required>
                        </div>

                        <div class="form-group col-md-4">
                            <label>Waktu Selesai</label>
                            <input type="time" name="end_time" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="location" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Status</label><br>
                        <input type="checkbox" name="is_active" value="1"> Aktif
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>
