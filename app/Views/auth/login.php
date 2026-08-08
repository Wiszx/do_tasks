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
            <a href="<?= base_url('login') ?>" class="tab-btn active">Login</a>
            <a href="<?= base_url('register') ?>" class="tab-btn">Register</a>
        </div>

        <!-- Form -->
        <form id="loginForm">
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" id="email" placeholder="nama@email.com" required>
                <div class="invalid-feedback" id="emailError"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrapper">
                    <input type="password" class="form-control" id="password" placeholder="Masukkan password" required>
                    <i class="fas fa-eye password-toggle" onclick="togglePassword('password')"></i>
                </div>
                <div class="invalid-feedback" id="passwordError"></div>
            </div>

            <button type="submit" class="btn-submit" id="btnSubmit">Login</button>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="<?= base_url('register') ?>">Daftar</a>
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

    // Form Submit
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        clearErrors();

        const btnSubmit = document.getElementById('btnSubmit');
        const originalText = btnSubmit.textContent;

        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;

        // Disable button
        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Loading...';

        try {
            const response = await fetch(`${API_URL}/api/auth/login`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    email: email,
                    password: password
                })
            });

            const data = await response.json();

            if (response.ok) {
                // Success - Save token & redirect
                localStorage.setItem('token', data.data.token);
                localStorage.setItem('user', JSON.stringify(data.data.user));

                Swal.fire({
                    icon: 'success',
                    title: 'Login Berhasil!',
                    text: `Selamat datang, ${data.data.user.nama}!`,
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: true,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#ff6b6b'
                }).then(() => {
                    window.location.href = `${API_URL}/dashboard`;
                });
            } else {
                // Error - SweetAlert2
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal!',
                    text: 'Email atau password salah',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: true,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#ff6b6b'
                });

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
                confirmButtonText: 'OK',
                confirmButtonColor: '#ff6b6b'
            });
            btnSubmit.disabled = false;
            btnSubmit.textContent = originalText;
        }
    });
</script>
<?= $this->endSection() ?>