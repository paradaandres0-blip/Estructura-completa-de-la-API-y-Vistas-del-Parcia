const API_URL = '/api';

if (localStorage.getItem('jwt_token')) {
    window.location.href = '/productos';
}

const form = document.getElementById('loginForm');
const errorEl = document.getElementById('error-msg');
const btnLogin = document.getElementById('btnLogin');
const togglePw = document.getElementById('togglePassword');
const pwInput = document.getElementById('password');
const toggleIcon = document.getElementById('togglePasswordIcon');

function setLoading(loading) {
    if (!btnLogin) return;
    btnLogin.disabled = loading;
    btnLogin.querySelector('.btn-login-label')?.classList.toggle('d-none', loading);
    btnLogin.querySelector('.btn-login-spinner')?.classList.toggle('d-none', !loading);
}

function showError(msg) {
    if (!errorEl) return;
    errorEl.textContent = msg;
    errorEl.classList.remove('d-none');
}

function hideError() {
    if (!errorEl) return;
    errorEl.classList.add('d-none');
    errorEl.textContent = '';
}

togglePw?.addEventListener('click', () => {
    if (!pwInput) return;
    const show = pwInput.type === 'password';
    pwInput.type = show ? 'text' : 'password';
    if (toggleIcon) {
        toggleIcon.classList.toggle('fa-eye', !show);
        toggleIcon.classList.toggle('fa-eye-slash', show);
    }
    togglePw.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
});

form?.addEventListener('submit', async (e) => {
    e.preventDefault();
    hideError();

    const usuario = document.getElementById('usuario')?.value?.trim() ?? '';
    const password = document.getElementById('password')?.value ?? '';

    if (!usuario || !password) {
        showError('Completa usuario y contraseña.');
        return;
    }

    setLoading(true);

    try {
        const response = await fetch(`${API_URL}/auth`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ usuario, password }),
        });

        let data = {};
        try {
            data = await response.json();
        } catch {
            data = {};
        }

        if (response.ok && data.access_token) {
            localStorage.setItem('jwt_token', data.access_token);
            window.location.href = '/productos';
            return;
        }

        showError(data.message || 'No se pudo iniciar sesión. Revisa tus datos.');
    } catch {
        showError('No hay conexión con el servidor. Comprueba la URL y que la API esté en marcha.');
    } finally {
        setLoading(false);
    }
});
