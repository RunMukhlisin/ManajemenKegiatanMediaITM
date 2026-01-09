// Toggle Password Visibility
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const svg = button.querySelector('svg');
    
    if (input.type === 'password') {
        input.type = 'text';
        button.textContent = '🙈';
    } else {
        input.type = 'password';
        button.textContent = '👁';
    }
}

// Show/Hide Forms
function showRegister() {
    document.getElementById('loginForm').classList.add('hidden');
    document.getElementById('registerForm').classList.remove('hidden');
    clearErrors();
}

function showLogin() {
    document.getElementById('registerForm').classList.add('hidden');
    document.getElementById('loginForm').classList.remove('hidden');
    clearErrors();
}

// Clear all errors
function clearErrors() {
    document.querySelectorAll('.error-message').forEach(el => {
        el.classList.remove('show');
        el.textContent = '';
    });
    document.querySelectorAll('.input-group').forEach(el => {
        el.classList.remove('error');
    });
    document.querySelectorAll('.success-message').forEach(el => {
        el.classList.remove('show');
        el.textContent = '';
    });
}

// Show error
function showError(inputId, message) {
    const errorEl = document.getElementById(inputId + 'Error');
    const groupEl = document.getElementById(inputId + 'Group');
    
    if (errorEl && groupEl) {
        errorEl.textContent = message;
        errorEl.classList.add('show');
        groupEl.classList.add('error');
    }
}

// Show success
function showSuccess(elementId, message) {
    const successEl = document.getElementById(elementId);
    if (successEl) {
        successEl.textContent = message;
        successEl.classList.add('show');
    }
}

// Validate Email
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Handle Login
function handleLogin() {
    const email = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPassword').value.trim();

    clearErrors();

    // Validasi client-side
    if (email === '') {
        showError('loginEmail', 'Email wajib diisi');
        return;
    }

    if (!validateEmail(email)) {
        showError('loginEmail', 'Format email tidak valid');
        return;
    }

    if (password === '') {
        showError('loginPassword', 'Password wajib diisi');
        return;
    }

    // Kirim request ke server
    fetch(baseUrl + 'auth/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showSuccess('loginSuccess', data.message || 'Login berhasil!');
            // Redirect ke dashboard setelah 1 detik
            setTimeout(() => {
                window.location.href = baseUrl + 'dashboard';
            }, 1000);
        } else {
            showError('loginPassword', data.message || 'Login gagal');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('loginPassword', 'Terjadi kesalahan server. Silakan coba lagi.');
    });
}

// Handle Register
function handleRegister() {
    const name = document.getElementById('registerName').value.trim();
    const email = document.getElementById('registerEmail').value.trim();
    const password = document.getElementById('registerPassword').value.trim();
    const confirm = document.getElementById('registerConfirmPassword').value.trim();

    clearErrors();

    // Validasi client-side
    if (name === '') {
        showError('registerName', 'Nama wajib diisi');
        return;
    }

    if (email === '') {
        showError('registerEmail', 'Email wajib diisi');
        return;
    }

    if (!validateEmail(email)) {
        showError('registerEmail', 'Format email tidak valid');
        return;
    }

    if (password === '') {
        showError('registerPassword', 'Password wajib diisi');
        return;
    }

    if (password.length < 6) {
        showError('registerPassword', 'Password minimal 6 karakter');
        return;
    }

    if (confirm === '') {
        showError('registerConfirmPassword', 'Konfirmasi password wajib diisi');
        return;
    }

    if (password !== confirm) {
        showError('registerConfirmPassword', 'Password tidak sama');
        return;
    }

    // Kirim request ke server
    fetch(baseUrl + 'auth/register', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `name=${encodeURIComponent(name)}&email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showSuccess('registerSuccess', data.message || 'Registrasi berhasil! Silakan login.');
            // Pindah ke form login setelah 2 detik
            setTimeout(() => {
                showLogin();
            }, 2000);
        } else {
            showError('registerEmail', data.message || 'Registrasi gagal');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('registerEmail', 'Terjadi kesalahan server. Silakan coba lagi.');
    });
}

// Enter key support
document.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        
        if (loginForm && !loginForm.classList.contains('hidden')) {
            handleLogin();
        } else if (registerForm && !registerForm.classList.contains('hidden')) {
            handleRegister();
        }
    }
});