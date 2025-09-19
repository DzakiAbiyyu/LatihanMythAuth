<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<div class="container">
    <div class="contentHome">
        <?php foreach ($home as $H) : ?>
        <h1><?= $H['headline']; ?></h1>
        <p>
            <?= $H['deskripsi']; ?>
        </p>
        <button class="btn">Beli Sekarang</button>
    </div>
    <div class="gambarHome">
        <img src="<?= base_url('image/home/' . $H['Gambar']); ?>" alt="">
    </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection('content'); ?>