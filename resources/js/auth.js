import { auth } from './firebase';

import {
    createUserWithEmailAndPassword,
    deleteUser,
    sendPasswordResetEmail,
    signInWithEmailAndPassword,
    signOut,
    updateProfile
} from 'firebase/auth';

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

const FIREBASE_ERROR_MESSAGES = {
    'auth/invalid-credential': 'Email atau password salah.',
    'auth/wrong-password': 'Password salah.',
    'auth/user-not-found': 'Email belum terdaftar. Silakan buat akun terlebih dahulu.',
    'auth/invalid-email': 'Format email tidak valid.',
    'auth/user-disabled': 'Akun ini telah dinonaktifkan.',
    'auth/email-already-in-use': 'Email sudah terdaftar. Silakan masuk atau gunakan email lain.',
    'auth/weak-password': 'Password terlalu lemah. Gunakan minimal 8 karakter.',
    'auth/missing-password': 'Password wajib diisi.',
    'auth/missing-email': 'Email wajib diisi.',
    'auth/too-many-requests': 'Terlalu banyak percobaan. Coba lagi nanti.',
    'auth/network-request-failed': 'Periksa koneksi internet kamu.',
    'auth/operation-not-allowed': 'Metode autentikasi ini sedang tidak diaktifkan.',
    'auth/invalid-api-key': 'Konfigurasi layanan autentikasi tidak valid. Hubungi administrator.',
    'auth/api-key-not-valid.-please-pass-a-valid-api-key.': 'Konfigurasi layanan autentikasi tidak valid. Hubungi administrator.',
    'auth/configuration-not-found': 'Layanan autentikasi belum dikonfigurasi dengan benar. Hubungi administrator.',
    'auth/internal-error': 'Terjadi kesalahan pada layanan autentikasi. Silakan coba lagi.'
};

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

function translateAuthError(error, fallbackMessage) {
    if (error?.code && FIREBASE_ERROR_MESSAGES[error.code]) {
        return FIREBASE_ERROR_MESSAGES[error.code];
    }

    if (error instanceof TypeError) {
        return 'Tidak dapat terhubung ke server. Periksa koneksi internet kamu.';
    }

    if (
        typeof error?.message === 'string' &&
        error.message.trim() !== '' &&
        !error.message.startsWith('Firebase:')
    ) {
        return error.message;
    }

    return fallbackMessage;
}

async function sendIdTokenToLaravel(idToken, extraPayload = {}) {
    let response;

    try {
        response = await fetch('/firebase/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({ idToken, ...extraPayload })
        });
    } catch {
        const error = new Error('Tidak dapat terhubung ke server. Periksa koneksi internet kamu.');
        error.isConnectionError = true;
        throw error;
    }

    let result = null;

    try {
        result = await response.json();
    } catch {
        result = null;
    }

    if (!response.ok) {
        if (response.status === 419) {
            throw new Error('Sesi halaman telah kedaluwarsa. Silakan muat ulang halaman.');
        }

        if (response.status === 429) {
            throw new Error('Terlalu banyak percobaan. Silakan coba lagi beberapa saat lagi.');
        }

        if (result && typeof result.message === 'string' && result.message.trim() !== '') {
            throw new Error(result.message);
        }

        throw new Error('Autentikasi gagal. Silakan coba kembali.');
    }

    if (!result || typeof result !== 'object') {
        throw new Error('Respon server tidak valid. Silakan coba kembali.');
    }

    return {
        message: typeof result.message === 'string' ? result.message : '',
        redirect: typeof result.redirect === 'string' && result.redirect !== ''
            ? result.redirect
            : '/dashboard'
    };
}

const loginForm = document.getElementById('loginForm');

if (loginForm) {
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const loginButton = document.getElementById('loginButton');
    const errorMessage = document.getElementById('errorMessage');
    const togglePassword = document.getElementById('togglePassword');
    const forgotPassword = document.getElementById('forgotPassword');
    const rememberInput = document.getElementById('remember');

    let isLoggingIn = false;
    let isSendingResetEmail = false;

    function showError(message) {
        errorMessage.textContent = message;
        errorMessage.style.display = 'block';
    }

    function hideError() {
        errorMessage.textContent = '';
        errorMessage.style.display = 'none';
    }

    function setLoginLoading(isLoading) {
        loginButton.disabled = isLoading;
        loginButton.textContent = isLoading ? 'Signing in...' : 'Sign In';
    }

    togglePassword.addEventListener('click', (event) => {
        event.preventDefault();

        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';
        togglePassword.textContent = isPassword ? 'Hide' : 'Show';
        togglePassword.setAttribute('aria-pressed', String(isPassword));
    });

    forgotPassword.addEventListener('click', async (event) => {
        event.preventDefault();

        if (isSendingResetEmail) {
            return;
        }

        const email = emailInput.value.trim();

        if (!email) {
            showError('Masukkan email terlebih dahulu.');
            emailInput.focus();
            return;
        }

        if (!EMAIL_PATTERN.test(email)) {
            showError('Format email tidak valid.');
            emailInput.focus();
            return;
        }

        isSendingResetEmail = true;

        try {
            await sendPasswordResetEmail(auth, email);
            showError('Link reset password telah dikirim jika email terdaftar.');
        } catch (error) {
            showError(
                translateAuthError(
                    error,
                    'Tidak dapat mengirim link reset password. Periksa email kamu.'
                )
            );
        } finally {
            isSendingResetEmail = false;
        }
    });

    loginForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (isLoggingIn) {
            return;
        }

        hideError();

        const email = emailInput.value.trim();
        const password = passwordInput.value;

        if (!email || !password) {
            showError('Email dan password wajib diisi.');
            (email ? passwordInput : emailInput).focus();
            return;
        }

        if (!EMAIL_PATTERN.test(email)) {
            showError('Format email tidak valid.');
            emailInput.focus();
            return;
        }

        isLoggingIn = true;
        setLoginLoading(true);

        try {
            // Login menggunakan Firebase
            const credential = await signInWithEmailAndPassword(
                auth,
                email,
                password
            );

            // Ambil ID Token Firebase
            const idToken = await credential.user.getIdToken();

            // Kirim token ke Laravel
            const result = await sendIdTokenToLaravel(idToken, {
                remember: Boolean(rememberInput?.checked)
            });

            // Pindah ke dashboard Laravel
            window.location.assign(result.redirect);
        } catch (error) {
            await signOut(auth).catch(() => {});

            showError(translateAuthError(error, 'Terjadi kesalahan saat login.'));

            isLoggingIn = false;
            setLoginLoading(false);
        }
    });
}


// ==========================================
// REGISTER FORMLY
// ==========================================

const registerForm = document.getElementById('registerForm');

if (registerForm) {
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('passwordConfirmation');
    const termsInput = document.getElementById('terms');

    const registerButton = document.getElementById('registerButton');
    const errorMessage = document.getElementById('errorMessage');
    const successMessage = document.getElementById('successMessage');

    const togglePassword = document.getElementById('togglePassword');
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');

    let isRegistering = false;

    function showRegisterError(message) {
        successMessage.style.display = 'none';
        errorMessage.textContent = message;
        errorMessage.style.display = 'block';
    }

    function showRegisterSuccess(message) {
        errorMessage.style.display = 'none';
        successMessage.textContent = message;
        successMessage.style.display = 'block';
    }

    function hideRegisterMessages() {
        errorMessage.style.display = 'none';
        successMessage.style.display = 'none';
    }

    function setRegisterLoading(isLoading) {
        registerButton.disabled = isLoading;
        registerButton.textContent = isLoading ? 'Creating Account...' : 'Create Account';
    }

    function toggleInputPassword(button, input) {
        button.addEventListener('click', (event) => {
            event.preventDefault();

            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';
            button.textContent = isPassword ? 'Hide' : 'Show';
            button.setAttribute('aria-pressed', String(isPassword));
        });
    }

    toggleInputPassword(togglePassword, passwordInput);
    toggleInputPassword(toggleConfirmPassword, confirmPasswordInput);

    registerForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (isRegistering) {
            return;
        }

        hideRegisterMessages();

        const name = nameInput.value.trim();
        const email = emailInput.value.trim();
        const password = passwordInput.value;
        const confirmPassword = confirmPasswordInput.value;

        if (!name) {
            showRegisterError('Nama lengkap wajib diisi.');
            nameInput.focus();
            return;
        }

        if (!email) {
            showRegisterError('Email wajib diisi.');
            emailInput.focus();
            return;
        }

        if (!EMAIL_PATTERN.test(email)) {
            showRegisterError('Format email tidak valid.');
            emailInput.focus();
            return;
        }

        if (password.length < 8) {
            showRegisterError('Password minimal harus 8 karakter.');
            passwordInput.focus();
            return;
        }

        if (password !== confirmPassword) {
            showRegisterError('Konfirmasi password tidak cocok.');
            confirmPasswordInput.focus();
            return;
        }

        if (!termsInput.checked) {
            showRegisterError('Silakan setujui syarat dan ketentuan terlebih dahulu.');
            return;
        }

        isRegistering = true;
        setRegisterLoading(true);

        let createdUser = null;
        let serverSynced = false;

        try {
            // 1. Membuat akun di Firebase
            const credential = await createUserWithEmailAndPassword(
                auth,
                email,
                password
            );

            createdUser = credential.user;

            // 2. Menyimpan nama ke profil Firebase
            await updateProfile(credential.user, {
                displayName: name
            });

            // 3. Mengambil Firebase ID Token terbaru
            const idToken = await credential.user.getIdToken(true);

            // 4. Mengirim token ke Laravel
            const result = await sendIdTokenToLaravel(idToken);
            serverSynced = true;

            showRegisterSuccess('Pendaftaran berhasil. Mengalihkan ke dashboard...');

            window.location.assign(result.redirect);
        } catch (error) {
            // Batalkan akun Firebase yang baru dibuat jika sinkronisasi ke Laravel gagal,
            // agar pengguna tidak terjebak dengan akun Firebase tanpa sesi Laravel.
            // Pada gangguan koneksi, akun Firebase dibiarkan agar pengguna bisa mencoba
            // masuk setelah koneksi pulih.
            if (createdUser && !serverSynced && !error.isConnectionError) {
                await deleteUser(createdUser).catch(() => {});
            }

            if (createdUser) {
                await signOut(auth).catch(() => {});
            }

            showRegisterError(
                translateAuthError(error, 'Terjadi kesalahan saat mendaftar.')
            );

            isRegistering = false;
            setRegisterLoading(false);
        }
    });
}
