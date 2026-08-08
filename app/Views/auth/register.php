<?= $this->extend('layouts/auth_layout') ?>

<?= $this->section('content') ?>
<div class="auth-container">
    <div class="auth-card">
        <!-- Logo -->
        <div class="auth-logo">
            <h1>Akun DoTask</h1>
        </div>

        <!-- Tabs -->
        <div class="tab-buttons">
            <a href="<?= base_url('login') ?>" class="tab-btn">Login</a>
            <a href="<?= base_url('register') ?>" class="tab-btn active">Register</a>
        </div>

        <!-- Form -->
        <form id="registerForm">
            <div class="form-group">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" placeholder="Nama lengkap">
                <div class="invalid-feedback" id="nama-error"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" id="email" placeholder="nama@email.com">
                <div class="invalid-feedback" id="email-error"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrapper">
                    <input type="password" class="form-control" id="password" placeholder="Minimal 6 karakter">
                    <i class="fas fa-eye password-toggle" onclick="togglePassword('password')"></i>
                </div>
                <div class="invalid-feedback" id="password-error"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <div class="input-wrapper">
                    <input type="password" class="form-control" id="konfirmasi_password" placeholder="Ulangi password">
                    <i class="fas fa-eye password-toggle" onclick="togglePassword('konfirmasi_password')"></i>
                </div>
                <div class="invalid-feedback" id="konfirmasi_password-error"></div>
            </div>

            <button type="submit" class="btn-submit" id="btnSubmit">Daftar</button>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="<?= base_url('login') ?>">Login</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const API_URL = '<?= base_url() ?>';

    // Toggle Password
    function togglePassword(id) {
        const input = document.getElementById(id);
        const icon = input.nextElementSibling;

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Clear Errors
    function clearErrors() {
        document.querySelectorAll('.form-control').forEach(input => {
            input.classList.remove('is-invalid');
        });
        document.querySelectorAll('.invalid-feedback').forEach(feedback => {
            feedback.classList.remove('show');
            feedback.textContent = '';
        });
    }

    // Show Error
    function showError(fieldId, message) {
        const input = document.getElementById(fieldId);
        const error = document.getElementById(fieldId + '-error');

        if (input && error) {
            input.classList.add('is-invalid');
            error.textContent = message;
            error.classList.add('show');
        }
    }

    // Form Submit
    document.getElementById('registerForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        clearErrors();

        const btnSubmit = document.getElementById('btnSubmit');
        const originalText = btnSubmit.textContent;

        // Get form data
        const nama = document.getElementById('nama').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const konfirmasi_password = document.getElementById('konfirmasi_password').value;

        // Client side validation
        let hasError = false;

        if (!nama) {
            showError('nama', 'Nama wajib diisi');
            hasError = true;
        }

        if (!email) {
            showError('email', 'Email wajib diisi');
            hasError = true;
        }

        if (!password) {
            showError('password', 'Password wajib diisi');
            hasError = true;
        } else if (password.length < 6) {
            showError('password', 'Password minimal 6 karakter');
            hasError = true;
        }

        if (!konfirmasi_password) {
            showError('konfirmasi_password', 'Konfirmasi password wajib diisi');
            hasError = true;
        } else if (password !== konfirmasi_password) {
            showError('konfirmasi_password', 'Konfirmasi password tidak sama');
            hasError = true;
        }

        if (hasError) return;

        // Disable button
        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Loading...';

        try {
            const response = await fetch(`${API_URL}/api/auth/register`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    nama: nama,
                    email: email,
                    password: password,
                    konfirmasi_password: konfirmasi_password
                })
            });

            const data = await response.json();

            if (response.ok) {
                // Success
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Registrasi berhasil! Silakan login.',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: true,
                    confirmButtonColor: '#ff6b6b',
                    confirmButtonText: 'Login Sekarang'
                }).then(() => {
                    window.location.href = `${API_URL}/login`;
                });
            } else {
                // Error from server
                if (data.messages) {
                    if (typeof data.messages === 'object') {
                        for (let field in data.messages) {
                            showError(field, data.messages[field]);
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: data.messages,
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: true,
                            confirmButtonColor: '#ff6b6b'
                        });
                    }
                }
                btnSubmit.disabled = false;
                btnSubmit.textContent = originalText;
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Terjadi kesalahan koneksi!',
                timer: 2000,
                timerProgressBar: true,
                showConfirmButton: true,
                confirmButtonColor: '#ff6b6b'
            });
            btnSubmit.disabled = false;
            btnSubmit.textContent = originalText;
        }
    });
</script>
<?= $this->endSection() ?>