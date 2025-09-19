<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MythAuth - Login</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        padding: 40px;
        width: 100%;
        max-width: 420px;
        position: relative;
        overflow: hidden;
    }

    .login-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
        background-size: 200% 100%;
        animation: shimmer 2s ease-in-out infinite;
    }

    @keyframes shimmer {

        0%,
        100% {
            background-position: 200% 0;
        }

        50% {
            background-position: -200% 0;
        }
    }

    .logo-section {
        text-align: center;
        margin-bottom: 30px;
    }

    .logo {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        color: white;
        font-weight: bold;
        margin-bottom: 15px;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .brand-name {
        font-size: 28px;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 5px;
    }

    .tagline {
        color: #666;
        font-size: 14px;
        margin-bottom: 30px;
    }

    .form-group {
        margin-bottom: 20px;
        position: relative;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: 500;
        font-size: 14px;
    }

    .form-input {
        width: 100%;
        padding: 15px;
        border: 2px solid #e1e5e9;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #fafbfc;
    }

    .form-input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-1px);
    }

    .form-input::placeholder {
        color: #aaa;
    }

    .password-toggle {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #666;
        font-size: 18px;
        user-select: none;
    }

    .password-toggle:hover {
        color: #667eea;
    }

    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .remember-me {
        display: flex;
        align-items: center;
        font-size: 14px;
        color: #555;
    }

    .remember-me input[type="checkbox"] {
        margin-right: 8px;
        accent-color: #667eea;
    }

    .forgot-password {
        color: #667eea;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
    }

    .forgot-password:hover {
        text-decoration: underline;
    }

    .login-btn {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }

    .login-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }

    .login-btn:active {
        transform: translateY(0);
    }

    .login-btn.loading {
        cursor: not-allowed;
        opacity: 0.8;
    }

    .login-btn.loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 20px;
        height: 20px;
        margin: -10px 0 0 -10px;
        border: 2px solid transparent;
        border-top: 2px solid white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .divider {
        text-align: center;
        margin: 25px 0;
        position: relative;
        color: #999;
        font-size: 14px;
    }

    .divider::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: #e1e5e9;
        z-index: 1;
    }

    .divider span {
        background: rgba(255, 255, 255, 0.95);
        padding: 0 15px;
        position: relative;
        z-index: 2;
    }

    .social-login {
        display: flex;
        gap: 10px;
        margin-bottom: 25px;
    }

    .social-btn {
        flex: 1;
        padding: 12px;
        border: 2px solid #e1e5e9;
        background: white;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 500;
    }

    .social-btn:hover {
        border-color: #667eea;
        transform: translateY(-1px);
    }

    .social-btn.google {
        color: #4285f4;
    }

    .social-btn.facebook {
        color: #1877f2;
    }

    .signup-link {
        text-align: center;
        font-size: 14px;
        color: #666;
    }

    .signup-link a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
    }

    .signup-link a:hover {
        text-decoration: underline;
    }

    .error-message {
        background: #fee;
        border: 1px solid #fcc;
        color: #c66;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        display: none;
    }

    .success-message {
        background: #efe;
        border: 1px solid #cfc;
        color: #6c6;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        display: none;
    }

    @media (max-width: 480px) {
        .login-container {
            padding: 30px 25px;
        }

        .brand-name {
            font-size: 24px;
        }

        .social-login {
            flex-direction: column;
        }
    }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="logo-section">
            <div class="logo">M</div>
            <h1 class="brand-name">MythAuth</h1>
            <p class="tagline">Secure authentication system</p>
        </div>

        <div class="error-message" id="errorMessage"></div>
        <div class="success-message" id="successMessage"></div>

        <form id="loginForm" novalidate>
            <div class="form-group">
                <label class="form-label" for="email">Email atau Username</label>
                <input type="text" class="form-input" id="email" name="email" placeholder="Masukkan email atau username"
                    required>
            </div>

            <div class="form-group" style="position: relative;">
                <label class="form-label" for="password">Password</label>
                <input type="password" class="form-input" id="password" name="password" placeholder="Masukkan password"
                    required>
                <span class="password-toggle" onclick="togglePassword()">👁️</span>
            </div>

            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" id="rememberMe" name="rememberMe">
                    Ingat saya
                </label>
                <a href="#" class="forgot-password" onclick="forgotPassword()">Lupa password?</a>
            </div>

            <button type="submit" class="login-btn" id="loginBtn">
                <span id="btnText">Masuk</span>
            </button>
        </form>

        <div class="divider">
            <span>atau</span>
        </div>

        <div class="social-login">
            <button class="social-btn google" onclick="socialLogin('google')">
                📧 Google
            </button>
            <button class="social-btn facebook" onclick="socialLogin('facebook')">
                📘 Facebook
            </button>
        </div>

        <div class="signup-link">
            Belum punya akun? <a href="#" onclick="showSignup()">Daftar di sini</a>
        </div>
    </div>

    <script>
    let isLoading = false;

    // Toggle password visibility
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.querySelector('.password-toggle');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.textContent = '🙈';
        } else {
            passwordInput.type = 'password';
            toggleIcon.textContent = '👁️';
        }
    }

    // Show error message
    function showError(message) {
        const errorDiv = document.getElementById('errorMessage');
        const successDiv = document.getElementById('successMessage');

        successDiv.style.display = 'none';
        errorDiv.textContent = message;
        errorDiv.style.display = 'block';

        setTimeout(() => {
            errorDiv.style.display = 'none';
        }, 5000);
    }

    // Show success message
    function showSuccess(message) {
        const errorDiv = document.getElementById('errorMessage');
        const successDiv = document.getElementById('successMessage');

        errorDiv.style.display = 'none';
        successDiv.textContent = message;
        successDiv.style.display = 'block';

        setTimeout(() => {
            successDiv.style.display = 'none';
        }, 3000);
    }

    // Set loading state
    function setLoading(loading) {
        isLoading = loading;
        const btn = document.getElementById('loginBtn');
        const btnText = document.getElementById('btnText');

        if (loading) {
            btn.classList.add('loading');
            btnText.style.opacity = '0';
            btn.disabled = true;
        } else {
            btn.classList.remove('loading');
            btnText.style.opacity = '1';
            btn.disabled = false;
        }
    }

    // Validate email
    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email) || email.length >= 3; // Allow username or email
    }

    // Handle form submission
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        if (isLoading) return;

        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const rememberMe = document.getElementById('rememberMe').checked;

        // Validation
        if (!email) {
            showError('Email atau username harus diisi');
            return;
        }

        if (!password) {
            showError('Password harus diisi');
            return;
        }

        if (password.length < 6) {
            showError('Password minimal 6 karakter');
            return;
        }

        setLoading(true);

        // Simulate API call
        try {
            await new Promise(resolve => setTimeout(resolve, 2000));

            // Simulate random success/failure for demo
            if (Math.random() > 0.3) {
                showSuccess('Login berhasil! Mengalihkan...');
                setTimeout(() => {
                    alert(
                        'Login berhasil! Dalam implementasi nyata, Anda akan diarahkan ke dashboard.');
                }, 1000);
            } else {
                showError('Email/username atau password salah');
            }
        } catch (error) {
            showError('Terjadi kesalahan. Silakan coba lagi.');
        } finally {
            setLoading(false);
        }
    });

    // Social login
    function socialLogin(provider) {
        showSuccess(`Mengalihkan ke login ${provider}...`);
        setTimeout(() => {
            alert(`Dalam implementasi nyata, ini akan mengalihkan ke ${provider} OAuth`);
        }, 1000);
    }

    // Forgot password
    function forgotPassword() {
        const email = prompt('Masukkan email Anda untuk reset password:');
        if (email && validateEmail(email)) {
            showSuccess('Link reset password telah dikirim ke email Anda');
        } else if (email) {
            showError('Format email tidak valid');
        }
    }

    // Show signup
    function showSignup() {
        alert('Dalam implementasi nyata, ini akan mengalihkan ke halaman registrasi');
    }

    // Add enter key support for better UX
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !isLoading) {
            document.getElementById('loginForm').dispatchEvent(new Event('submit'));
        }
    });

    // Auto-focus first input
    window.addEventListener('load', function() {
        document.getElementById('email').focus();
    });
    </script>
</body>

</html>