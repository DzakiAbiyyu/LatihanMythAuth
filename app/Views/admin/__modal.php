<!-- Modal Edit Data -->
<div class="modal fade" id="management-content__modal-edit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="management-content__modal modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Home</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?php foreach($home as $h): ?>

            <form action="<?= base_url('update/' . $h['id']); ?>" method="post" enctype="multipart/form-data">

                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Headline</label>
                        <input type="text" name="headline" value="<?= esc($h['headline']); ?>" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"><?= esc($h['deskripsi']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Gambar saat ini</label><br>
                        <img src="<?= base_url('image/home/' . $h['Gambar']); ?>" width="150">
                    </div>
                    <div class="mb-3">
                        <label>Ganti gambar (opsional)</label>
                        <input type="file" name="Gambar" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
            <?php endforeach; ?>
        </div>
    </div>
</div>