<?php
$pageTitle = 'Profil';
?>
<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row g-4">

        <!-- PROFILE CARD -->
        <div class="col-lg-4">
            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar" id="profileAvatar">U</div>
                    <h4 id="profileName">User</h4>
                    <p id="profileEmail">user@email.com</p>
                </div>

                <div class="profile-stats">
                    <div class="stat-item">
                        <i class="fas fa-tasks"></i>
                        <div>
                            <h5 id="totalTasks">0</h5>
                            <p>Total Tugas</p>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-spinner"></i>
                        <div>
                            <h5 id="pendingTasks">0</h5>
                            <p>Pending</p>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h5 id="progressTasks">0</h5>
                            <p>Progress</p>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <h5 id="completedTasks">0</h5>
                            <p>Selesai</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FORM EDIT PROFILE -->
        <div class="col-lg-8">
            <div class="form-card">
                <div class="form-card-header">
                    <h5><i class="fas fa-user-edit"></i> Edit Profil</h5>
                </div>

                <div class="form-card-body">
                    <form id="formProfile">

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>

                        <!-- PASSWORD LAMA -->
                        <div class="mb-3">
                            <label class="form-label">Password Lama</label>
                            <div class="password-wrapper">
                                <input type="password" class="form-control" id="password_lama"
                                    placeholder="Wajib jika ganti password">
                                <i class="fas fa-eye toggle-password"
                                    onclick="togglePassword('password_lama')"></i>
                            </div>
                        </div>

                        <!-- PASSWORD BARU -->
                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <div class="password-wrapper">
                                <input type="password" class="form-control" id="password">
                                <i class="fas fa-eye toggle-password"
                                    onclick="togglePassword('password')"></i>
                            </div>
                        </div>

                        <!-- KONFIRMASI -->
                        <div class="mb-4">
                            <label class="form-label">Konfirmasi Password</label>
                            <div class="password-wrapper">
                                <input type="password" class="form-control" id="password_confirm">
                                <i class="fas fa-eye toggle-password"
                                    onclick="togglePassword('password_confirm')"></i>
                            </div>
                        </div>

                        <button class="btn-submit" id="btnSave">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            <!-- DANGER ZONE -->
            <div class="danger-card mt-4">
                <div class="danger-header">
                    <h5><i class="fas fa-exclamation-triangle"></i> Danger Zone</h5>
                </div>
                <div class="danger-body">
                    <p>Akun akan dihapus permanen.</p>
                    <button class="btn-danger-zone" onclick="deleteAccount()">
                        <i class="fas fa-trash"></i> Hapus Akun
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<style>
    .profile-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .profile-header {
        background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
        padding: 40px 24px;
        text-align: center;
        color: white;
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: white;
        color: #ff6b6b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        font-weight: 700;
        margin: 0 auto 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .profile-header h4 {
        margin: 0 0 8px;
        font-size: 24px;
        font-weight: 700;
    }

    .profile-header p {
        margin: 0;
        font-size: 14px;
        opacity: 0.9;
    }

    .profile-stats {
        padding: 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px;
        background: #f8fafc;
        border-radius: 12px;
        transition: all 0.3s;
    }

    .stat-item:hover {
        background: #fff5f5;
        transform: translateX(4px);
    }

    .stat-item i {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
        color: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .stat-item div {
        flex: 1;
    }

    .stat-item h5 {
        margin: 0 0 4px;
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
    }

    .stat-item p {
        margin: 0;
        font-size: 13px;
        color: #64748b;
    }

    .form-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .form-card-header {
        padding: 20px 24px;
        border-bottom: 2px solid #f1f5f9;
        background: linear-gradient(135deg, #fff5f5 0%, #fff 100%);
    }

    .form-card-header h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
    }

    .form-card-header i {
        color: #ff6b6b;
        margin-right: 10px;
    }

    .form-card-body {
        padding: 28px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
        display: block;
    }

    .form-control {
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s;
        width: 100%;
    }

    .form-control:focus {
        border-color: #ff6b6b;
        box-shadow: 0 0 0 4px rgba(255, 107, 107, 0.1);
        outline: none;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper .form-control {
        padding-right: 45px;
    }

    .toggle-password {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        cursor: pointer;
        transition: all 0.2s;
    }

    .toggle-password:hover {
        color: #ff6b6b;
    }

    .form-text {
        display: block;
        margin-top: 6px;
        font-size: 12px;
        color: #64748b;
    }

    .btn-submit {
        width: 100%;
        padding: 16px 32px;
        background: linear-gradient(135deg, #ff6b6b 0%, #ff5252 100%);
        border: none;
        border-radius: 12px;
        color: white;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 16px rgba(255, 107, 107, 0.3);
    }

    .btn-submit:hover {
        background: linear-gradient(135deg, #ff5252 0%, #ff3838 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
    }

    .danger-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        border: 2px solid #fee2e2;
    }

    .danger-header {
        padding: 16px 24px;
        background: #fee2e2;
    }

    .danger-header h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #dc2626;
    }

    .danger-header i {
        margin-right: 8px;
    }

    .danger-body {
        padding: 24px;
    }

    .danger-body p {
        margin: 0 0 16px;
        color: #64748b;
        font-size: 14px;
    }

    .btn-danger-zone {
        padding: 12px 24px;
        background: #dc2626;
        border: none;
        border-radius: 10px;
        color: white;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-danger-zone:hover {
        background: #b91c1c;
        transform: translateY(-2px);
    }

    @media (max-width: 991px) {
        .profile-card {
            margin-bottom: 24px;
        }
    }
</style>

<script>
    const user = JSON.parse(localStorage.getItem('user') || '{}');
    document.addEventListener('DOMContentLoaded', () => {
        // const user = JSON.parse(localStorage.getItem('user'));

        if (!user) return;

        profileName.textContent = user.nama;
        profileEmail.textContent = user.email;
        profileAvatar.textContent = user.nama.charAt(0).toUpperCase();

        nama.value = user.nama;
        email.value = user.email;

        loadStats();
    });

    /* =========================
       LOAD TASK STATS (FIXED)
    ========================= */
    async function loadStats() {
        const token = localStorage.getItem('token');

        try {
            const [all, pending, progress, done] = await Promise.all([
                fetch(`${API_URL}/api/tasks`, {
                    headers: {
                        Authorization: `Bearer ${token}`
                    }
                }),
                fetch(`${API_URL}/api/tasks?status=0`, {
                    headers: {
                        Authorization: `Bearer ${token}`
                    }
                }),
                fetch(`${API_URL}/api/tasks?status=1`, {
                    headers: {
                        Authorization: `Bearer ${token}`
                    }
                }),
                fetch(`${API_URL}/api/tasks?status=2`, {
                    headers: {
                        Authorization: `Bearer ${token}`
                    }
                })
            ]);

            const allJson = await all.json();
            const pendingJson = await pending.json();
            const progressJson = await progress.json();
            const doneJson = await done.json();

            totalTasks.textContent = allJson.data?.length || 0;
            pendingTasks.textContent = pendingJson.data?.length || 0;
            progressTasks.textContent = progressJson.data?.length || 0;
            completedTasks.textContent = doneJson.data?.length || 0;

        } catch {
            totalTasks.textContent =
                pendingTasks.textContent =
                progressTasks.textContent =
                completedTasks.textContent = 0;
        }
    }

    /* =========================
       UPDATE PROFILE
    ========================= */
    formProfile.addEventListener('submit', async e => {
        e.preventDefault();

        const data = {};

        const namaVal = nama.value.trim();
        const emailVal = email.value.trim();

        // ✔️ kirim hanya jika ada perubahan
        if (namaVal && namaVal !== user.nama) {
            data.nama = namaVal;
        }

        if (emailVal && emailVal !== user.email) {
            data.email = emailVal;
        }

        const passLama = password_lama.value;
        const passBaru = password.value;
        const passConf = password_confirm.value;

        // 🔐 HANYA jika user mau ganti password
        if (passLama || passBaru || passConf) {

            if (!passLama)
                return Swal.fire('Error', 'Password lama wajib diisi', 'error');

            if (!passBaru || passBaru.length < 6)
                return Swal.fire('Error', 'Password baru minimal 6 karakter', 'error');

            if (passBaru !== passConf)
                return Swal.fire('Error', 'Konfirmasi password tidak sama', 'error');

            data.password_lama = passLama;
            data.password = passBaru;
            data.konfirmasi_password = passConf;
        }

        // ❌ tidak ada perubahan sama sekali
        if (Object.keys(data).length === 0) {
            return Swal.fire('Info', 'Tidak ada data yang diubah', 'info');
        }

        try {
            const res = await fetch(`${API_URL}/api/auth/update`, {
                method: 'PUT',
                headers: {
                    Authorization: `Bearer ${localStorage.getItem('token')}`,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await res.json();

            if (!res.ok) {
                return Swal.fire('Error', parseMessage(result.messages), 'error');
            }

            // 🔥 Logout hanya jika API minta
            if (result.logout) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Perubahan sensitif, silahkan login ulang',
                    timer: 2000
                });
                localStorage.clear();
                setTimeout(() => location.href = `${API_URL}/login`, 2000);
                return;
            }

            // ✔️ update local user
            const updatedUser = {
                ...user,
                ...result.data
            };
            localStorage.setItem('user', JSON.stringify(updatedUser));

            Swal.fire('Success', 'Profil berhasil diperbarui', 'success');
            setTimeout(() => location.reload(), 1000);

        } catch (err) {
            Swal.fire('Error', 'Network error', 'error');
        }
    });


    /* =========================
       DELETE ACCOUNT
    ========================= */
    async function deleteAccount() {

        /* =====================
           STEP 1: INPUT PASSWORD
        ===================== */
        const {
            value: password
        } = await Swal.fire({
            title: 'Konfirmasi Password',
            html: `
        <div style="position: relative; margin-top: 10px;">
            <input 
                id="swal-password"
                type="password"
                class="swal2-input"
                placeholder="Masukkan password"
                style="width: 80%; padding-right: 44px; box-sizing: border-box;"
            />
            <span 
                id="togglePassword"
                style="position: absolute; right: 60px; top: 60%; transform: translateY(-50%); cursor: pointer; color: #9ca3af; font-size: 20px;"
            >
                <i class="fas fa-eye"></i>
            </span>
        </div>
        `,
            showCancelButton: true,
            confirmButtonText: 'Lanjutkan',
            cancelButtonText: 'Batal',
            focusConfirm: false,
            preConfirm: () => {
                const input = document.getElementById('swal-password');
                if (!input.value) {
                    Swal.showValidationMessage('Password wajib diisi');
                    return false;
                }
                return input.value; // cuma simpan password, jangan panggil API dulu
            },
            didOpen: () => {
                const toggle = document.getElementById('togglePassword');
                const input = document.getElementById('swal-password');

                toggle.addEventListener('click', () => {
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    toggle.innerHTML = isPassword ?
                        '<i class="fas fa-eye-slash"></i>' :
                        '<i class="fas fa-eye"></i>';
                });
            }
        });

        if (!password) return; // user batal input password

        /* =====================
           STEP 2: FINAL CONFIRM
        ===================== */
        const confirm = await Swal.fire({
            title: '⚠️ Yakin ingin menghapus akun?',
            html: `<p style="margin-bottom: 0">Tindakan ini <b>PERMANEN</b> dan tidak dapat dibatalkan.</p>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus akun saya',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc2626'
        });

        if (!confirm.isConfirmed) return;

        /* =====================
           STEP 3: DELETE API
        ===================== */
        try {
            const res = await fetch(`${API_URL}/api/auth/me`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    Authorization: `Bearer ${localStorage.getItem('token')}`
                },
                body: JSON.stringify({
                    password
                })
            });

            if (!res.ok) {
                const data = await res.json().catch(() => null);
                const msg = data?.message || 'Password salah atau terjadi kesalahan';
                return Swal.fire('Gagal', msg, 'error');
            }

            Swal.fire({
                icon: 'success',
                title: 'Akun dihapus',
                text: 'Goodbye 👋',
                timer: 2000,
                timerProgressBar: true,
                showConfirmButton: true,
                confirmButtonText: 'OK',
                confirmButtonColor: '#ff6b6b'
            });

            localStorage.clear();
            setTimeout(() => {
                window.location.href = `${API_URL}/login`;
            }, 1600);

        } catch (err) {
            Swal.fire('Error', 'Terjadi kesalahan jaringan', 'error');
        }
    }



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

    function parseMessage(msg) {
        if (!msg) return 'Terjadi kesalahan';

        if (typeof msg === 'string') return msg;

        if (typeof msg === 'object') {
            return Object.values(msg).join('\n');
        }

        return 'Terjadi kesalahan';
    }
</script>
<?= $this->endSection() ?>