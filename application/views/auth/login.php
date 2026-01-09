<div id="loginForm" class="form-card">
    <a href="index.php" class="back-btn"><b>←</b></a>
    <div class="logo-container">
        <div class="logo-glow"></div>
        <div class="logo">
            <!-- SVG TETAP -->
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                <path d="M2 17l10 5 10-5"></path>
                <path d="M2 12l10 5 10-5"></path>
            </svg>
        </div>
    </div>

    <div class="form-header">
        <h2 class="form-title">Selamat Datang Kembali</h2>
        <p class="form-subtitle">Silakan masuk ke akun Anda</p>
    </div>

    <div class="success-message" id="loginSuccess"></div>

    <!-- EMAIL -->
    <div class="input-group" id="loginEmailGroup">
        <input type="email" class="form-input" id="loginEmail" placeholder="Alamat Email">
        <div class="error-message" id="loginEmailError"></div>
    </div>

    <!-- PASSWORD -->
    <div class="input-group" id="loginPasswordGroup">
        <input type="password" class="form-input" id="loginPassword" placeholder="Password">
        <button type="button" class="toggle-password"
            onclick="togglePassword('loginPassword', this)">
            👁
        </button>
        <div class="error-message" id="loginPasswordError"></div>
    </div>

    <div class="forgot-password">
        <a href="#">Lupa Password?</a>
    </div>

    <button class="submit-btn" onclick="handleLogin()">Masuk Sekarang</button>

    <div class="divider"><span>Atau</span></div>

    <div class="switch-form">
        Belum punya akun? <button onclick="showRegister()">Daftar</button>
    </div>
</div>
