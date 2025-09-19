<?= $this->extend('layout/access/templates/template'); ?>
<?= $this->section('content'); ?>
<!-- <h1>halooooo</h1> -->
<div class="auth-container">
    <div class="auth-header">
        <div class="auth-logo">
            <i class="fas fa-lock"></i>
        </div>
        <h3 class="mb-0">Sistem Autentikasi</h3>
        <p class="mb-0">Masuk atau buat akun baru</p>
    </div>

    <div class="auth-body">
        <!-- <ul class="nav nav-tabs" id="authTabs" role="tablist"> -->
        <!-- <li class="nav-item" role="presentation"> -->
        <!-- <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" -->
        <!-- type="button" role="tab"> -->
        <!-- <i class="fas fa-sign-in-alt me-2" -->
        <!-- onclick="window.location.href='<?= base_url('access/login'); ?>'"></i>Login -->
        <!-- </button> -->
        <!-- </li> -->
        <!-- <li class="nav-item" role="presentation"> -->
        <!-- <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" -->
        <!-- role="tab" onclick="window.location.href='<?= base_url('access/register'); ?>'"> -->
        <!-- <i class="fas fa-user-plus me-2"></i>Register -->
        <!-- </button> -->
        <!-- </li> -->
        <!-- </ul> -->

        <!-- Nav tabs -->
        <ul class="nav nav-tabs" id="authTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= ($activeTab === 'login') ? 'active' : ''; ?>" id="login-tab"
                    data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab">
                    Login
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= ($activeTab === 'register') ? 'active' : ''; ?>" id="register-tab"
                    data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab">
                    Register
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= ($activeTab === 'forgot') ? 'active' : ''; ?>" id="forgot-tab"
                    data-bs-toggle="tab" data-bs-target="#forgot" type="button" role="tab">
                    forgot
                </button>
            </li>
        </ul>


        <div class="tab-content" id="authTabsContent">
            <div class="tab-pane fade <?= ($activeTab === 'login') ? 'show active' : ''; ?>" id="login" role="tabpanel">
                <!-- Login Form -->
                <?= $this->include('layout/access/login'); ?>
            </div>
            <div class="tab-pane fade <?= ($activeTab === 'register') ? 'show active' : ''; ?>" id="register"
                role="tabpanel">
                <!-- Register Form -->
                <?= $this->include('layout/access/register'); ?>
            </div>
            <div class="tab-pane fade <?= ($activeTab === 'forgot') ? 'show active' : ''; ?>" id="forgot"
                role="tabpanel">
                <!-- Forgot Password Form (Hidden by default) -->
                <?= $this->include('layout/access/forgot'); ?>
            </div>
        </div>
    </div>
    <!-- <a href="#" class="auth-link" onclick="showForgotPassword()">Lupa password?</a> -->

    <div class="auth-footer ">
        <p class="mb-0">© 2024 Auth System. All rights reserved.</p>
    </div>
</div>

<?= $this->endSection(); ?>