<nav class="navbar navbar-expand-lg navbar-light bg-white shadow fixed-top">
    <div class="container-fluid">
        <!-- Logo Kiri -->
        <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">LOGO</a>

        <!-- Tombol Hamburger -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu Tengah & Kanan -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <!-- Menu Tengah -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/') ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/shoping') ?>">Belanja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/contact') ?>">Kontak</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/address') ?>">Alamat</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/about') ?>">Tentang Kami</a>
                </li>
            </ul>

            <!-- Bagian Kanan -->
            <div class="d-flex align-items-center gap-3">
                <!-- Search -->
                <a href="#" class="text-dark">
                    <i class="bi bi-search fs-5"></i>
                </a>
                <!-- Keranjang -->
                <a href="#" class="text-dark">
                    <i class="bi bi-cart fs-5"></i>
                </a>
                <!-- Tombol -->
                <a href="<?= base_url('access/index') ?>" class="btn btn-outline-primary rounded-pill p-1">Masuk</a>
                <a href="<?= base_url('access/register') ?>" class="btn btn-primary rounded-pill p-1">Daftar</a>
            </div>
        </div>
    </div>
</nav>


<!-- <nav class="navbar"> -->
<!-- <a href="" class="logo">sssssssssss</a> -->
<!-- <ul class="nav-links"> -->
<!-- <li><a href="<?= base_url('/') ?>">Home</a></li> -->
<!-- <li><a href="<?= base_url('/shoping') ?>">Belanja</a></li> -->
<!-- <li><a href="<?= base_url('/contact') ?>">Kontak</a></li> -->
<!-- <li><a href="<?= base_url('/address') ?>">Alamat</a></li> -->
<!-- <li><a href="<?= base_url('/about') ?>">Tentang Kami</a></li> -->
<!-- </ul> -->
<!-- <div class="auth-buttons"> -->
<!-- <a href="#"><i data-feather="search"></i></a> -->
<!-- <a href="#"><i data-feather="shopping-cart"></i></a> -->
<!-- <a href="#" class="hamburger"><i data-feather="menu"></i></a> -->
<!-- <a href="" class="masuk">Masuk</a> -->
<!-- <a href="" class="daftar">Daftar</a> -->
<!-- </div> -->
<!-- </nav> -->