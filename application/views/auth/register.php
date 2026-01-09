<div id="registerForm" class="form-card hidden">
    <div class="logo-container">
        <div class="logo-glow"></div>
        <div class="logo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                <path d="M2 17l10 5 10-5"></path>
                <path d="M2 12l10 5 10-5"></path>
            </svg>
        </div>
    </div>

    <div class="form-header">
        <h2 class="form-title">Mulai Perjalanan Anda</h2>
        <p class="form-subtitle">Buat akun baru</p>
    </div>

    <div class="success-message" id="registerSuccess"></div>

    <div class="input-group" id="registerNameGroup">
        <input type="text" class="form-input" id="registerName" placeholder="Nama Lengkap">
        <div class="error-message" id="registerNameError"></div>
    </div>

    <div class="input-group" id="registerEmailGroup">
        <input type="email" class="form-input" id="registerEmail" placeholder="Alamat Email">
        <div class="error-message" id="registerEmailError"></div>
    </div>

    <div class="input-group" id="registerPasswordGroup">
        <input type="password" class="form-input" id="registerPassword" placeholder="Password">
        <div class="error-message" id="registerPasswordError"></div>
    </div>

    <div class="input-group" id="registerConfirmPasswordGroup">
        <input type="password" class="form-input" id="registerConfirmPassword" placeholder="Konfirmasi Password">
        <div class="error-message" id="registerConfirmPasswordError"></div>
    </div>

    <button class="submit-btn" onclick="handleRegister()">Buat Akun</button>

    <div class="divider"><span>Atau</span></div>

    <div class="switch-form">
        Sudah punya akun? <button onclick="showLogin()">Masuk</button>
    </div>
</div>
