<?= $this->extend('layout/admin/indexAdmin'); ?>
<?= $this->section('content'); ?>


<div class="header">
    <h2>Dashboard</h2>
    <p>Selamat datang kembali, Admin!</p>
</div>

<div class="stats">
    <div class="card">
        <h3>Total Pengguna</h3>
        <p>12,348</p>
        <span style="color:green;">↗ 12% dari bulan lalu</span>
    </div>
    <div class="card">
        <h3>Total Pesanan</h3>
        <p>3,421</p>
        <span style="color:green;">↗ 8% dari bulan lalu</span>
    </div>
    <div class="card">
        <h3>Pendapatan</h3>
        <p>Rp 45.6M</p>
        <span style="color:green;">↗ 15% dari bulan lalu</span>
    </div>
    <div class="card">
        <h3>Tingkat Konversi</h3>
        <p>3.24%</p>
        <span style="color:red;">↘ 2% dari bulan lalu</span>
    </div>
</div>

<div class="card">
    <h3>Penjualan Bulanan</h3>
    <div class="chart-container">
        <canvas id="salesChart"></canvas>
    </div>
</div>

<?= $this->endSection('content'); ?>