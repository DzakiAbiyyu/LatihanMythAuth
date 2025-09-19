<!-- form login -->
<?php if (session()->getFlashdata('message')) : ?>
<div class="alert alert-success">
    <?= session()->getFlashdata('message') ?>
</div>
<?php endif; ?>


<!-- <div class="tab-pane fade show active" id="login" role="tabpanel"> -->
<form id="loginForm">
    <div class="alert alert-info">
        <small><i class="fas fa-info-circle me-2"></i>Gunakan akun Anda untuk masuk</small>
    </div>
    <div class="form-group input-icon">
        <i class="fas fa-envelope"></i>
        <input type="email" class="form-control" id="loginEmail" placeholder="Email" required>
    </div>
    <div class="form-group input-icon">
        <i class="fas fa-lock"></i>
        <input type="password" class="form-control" id="loginPassword" placeholder="Password" required>
        <span class="password-toggle" onclick="togglePassword('loginPassword')">
            <i class="fas fa-eye"></i>
        </span>
    </div>
    <div class="form-switch">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="rememberMe">
            <label class="form-check-label" for="rememberMe">Ingat saya</label>
        </div>
        <!-- <a href="#" class="auth-link" onclick="showForgotPassword()">Lupa password?</a> -->
    </div>
    <button type="submit" class="btn-auth">
        <i class="fas fa-sign-in-alt me-2"></i>Masuk
    </button>
</form>
<!-- </div> -->