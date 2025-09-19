<?php if (session()->has('errors')) : ?>
<div class="alert alert-danger">
    <ul class="mb-0">
        <?php foreach (session('errors') as $error) : ?>
        <li><?= esc($error) ?></li>
        <?php endforeach ?>
    </ul>
</div>
<?php endif; ?>

<form action="<?= site_url('access/Register') ?>" method="post" id="registerForm">
    <?= csrf_field() ?>
    <div class="alert alert-info">
        <small><i class="fas fa-info-circle me-2"></i><?= lang('Auth.register') ?></small>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <input type="text" class="form-control" name="username" id="username" placeholder="Username" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <input type="text" class="form-control" name="fullName" id="fullname" placeholder="Fullname" required>
            </div>
        </div>
    </div>
    <div class="form-group input-icon">
        <i class="fas fa-envelope"></i>
        <input type="email" class="form-control" name="email" id="registerEmail" placeholder="Email" required>
    </div>
    <div class="form-group input-icon">
        <i class="fas fa-lock"></i>
        <input type="password" class="form-control" name="password" id="registerPassword" placeholder="Password"
            required>
        <span class="password-toggle">
            <i class="fas fa-eye"></i>
        </span>
    </div>
    <div class="form-group input-icon">
        <i class="fas fa-lock"></i>
        <input type="password" class="form-control" name="pass_confirm" id="confirmPassword"
            placeholder="Konfirmasi Password" required>
        <span class="password-toggle">
            <i class="fas fa-eye"></i>
        </span>
    </div>
    <button type="submit" class="btn-auth">
        <i class="fas fa-user-plus me-2"></i>Daftar
    </button>
</form>
<!-- </div> -->