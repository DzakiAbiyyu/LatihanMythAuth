<!-- <div class="form-section" id="forgotPassword"> -->
<div class="d-flex align-items-center mb-4">
    <button class="btn btn-sm btn-outline-secondary me-3" onclick="hideForgotPassword()">
        <i class="fas fa-arrow-left"></i>
    </button>
    <h5 class="mb-0">Reset Password</h5>
</div>
<form id="forgotForm">
    <div class="alert alert-info">
        <small><i class="fas fa-info-circle me-2"></i>Masukkan email Anda untuk menerima link reset
            password</small>
    </div>
    <div class="form-group input-icon">
        <i class="fas fa-envelope"></i>
        <input type="email" class="form-control" id="forgotEmail" placeholder="Email" required>
    </div>
    <button type="submit" class="btn-auth">
        <i class="fas fa-paper-plane me-2"></i>Kirim Link Reset
    </button>
</form>
<!-- </div> -->