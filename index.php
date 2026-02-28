<?php
require_once __DIR__ . '/config.php'; // pastikan session & $koneksi tersedia
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Pengaduan Masyarakat</title>

    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="assets/css/style.css" rel="stylesheet">

    <style>
        /* Sentuhan kecil agar modal mirip contoh */
        .form-title {
            font-weight: 800;
            font-size: 20px;
        }

        .form-hint {
            color: #6b7280;
            margin: 0 0 8px;
        }

        .input-icon {
            width: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            border: 1px solid #e6ebf5;
            border-right: 0;
            border-radius: .5rem 0 0 .5rem;
            color: #243b64;
        }

        .input-icon+.form-control {
            border-left: 0;
        }

        /* text area alamat agak tinggi */
        textarea[name="alamat"] {
            min-height: 110px
        }

        .card-footer-login {
            text-align: center
        }
    </style>
</head>

<body>

    <div class="card card-login">
        <div class="card-head">
            <img src="assets/img/logo.png" alt="Logo" class="logo">
            <div class="title">Selamat Datang di Website Pengaduan Lingkungan</div>
            <div class="subtitle">Kelurahan Neroktog</div>
        </div>

        <div class="card-body card-body-login">
            <?php if (!empty($_SESSION['flash_error'])): ?>
                <div class="alert alert-danger py-2">
                    <?= $_SESSION['flash_error'];
                    unset($_SESSION['flash_error']); ?>
                </div>
            <?php endif; ?>

            <!-- LOGIN -->
            <form action="auth.php" method="post" autocomplete="off" id="loginForm" novalidate>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text"
                        class="form-control"
                        id="username"
                        name="username"
                        placeholder="Masukkan username..."
                        autocomplete="username"
                        spellcheck="false"
                        maxlength="15"
                        pattern="[a-z0-9]{1,15}"
                        data-username-clean="true"
                        required>
                    <div class="invalid-feedback">Username maksimal 15 karakter (huruf kecil & angka saja).</div>
                </div>

                <div class="mb-2">
                    <label for="password" class="form-label">Password</label>
                    <input type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Masukkan password..."
                        autocomplete="current-password"
                        maxlength="25" required>
                    <div class="invalid-feedback">Password wajib diisi (maks. 25 karakter).</div>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-login">Login</button>
            </form>

            <!-- Link pendaftaran -->
            <div class="text-center mt-3">
                <a href="#" id="openRegister" class="text-primary text-decoration-none">
                    Belum punya akun? Daftar disini
                </a>
            </div>

            <!-- Lupa password -->
            <div class="text-center mt-2">
                <a href="#" id="openForgot" class="text-decoration-none">
                    Lupa password?
                </a>
            </div>
        </div>

        <div class="card-footer-login">© 2025 Achmad Yusuf</div>
    </div>

    <!-- ============ MODAL PENDAFTARAN ============ -->
    <div class="modal fade" id="regModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:640px">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="form-title">Form Pendaftaran</div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="form-hint">Buat akun baru untuk dapat mengajukan pengaduan.</p>

                    <!-- alert dinamis -->
                    <div id="regAlert" class="alert d-none" role="alert"></div>

                    <form id="regForm" autocomplete="off" novalidate>
                        <!-- Nama lengkap -->
                        <label class="form-label">Nama Lengkap</label>
                        <div class="input-group mb-1">
                            <span class="input-icon rounded-start"><i class="bi bi-person-badge"></i></span>
                            <input type="text" class="form-control" name="nama_lengkap"
                                placeholder="Masukkan nama lengkap"
                                minlength="3" maxlength="25" required>
                            <div class="invalid-feedback">Nama lengkap minimal 3 karakter (maks. 25).</div>
                        </div>

                        <!-- NIK -->
                        <label class="form-label mt-3">NIK</label>
                        <div class="input-group mb-1">
                            <span class="input-icon"><i class="bi bi-credit-card-2-front"></i></span>
                            <input type="text" class="form-control"
                                name="nik"
                                placeholder="Masukkan NIK (16 digit)"
                                maxlength="16"
                                inputmode="numeric"
                                pattern="[0-9]{16}"
                                required>
                            <div class="invalid-feedback">NIK harus 16 digit angka.</div>
                        </div>

                        <!-- Username -->
                        <label class="form-label mt-3">Username</label>
                        <div class="input-group mb-1">
                            <span class="input-icon"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control"
                                name="username"
                                placeholder="Masukkan username"
                                minlength="3"
                                maxlength="15"
                                pattern="[a-z0-9]{3,15}"
                                data-username-clean="true"
                                required>
                            <div class="invalid-feedback">Username minimal 3 karakter (maks. 15).</div>
                        </div>
                        <div class="form-text text-muted">Gunakan huruf kecil tanpa spasi (a-z, 0-9).</div>

                        <!-- Email -->
                        <label class="form-label mt-3">Email</label>
                        <div class="input-group mb-1">
                            <span class="input-icon"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" name="email"
                                placeholder="contoh@email.com"
                                maxlength="50"
                                data-email-clean="true"
                                required>
                            <div class="invalid-feedback">Email wajib diisi (maks. 50 karakter, format valid).</div>
                        </div>

                        <!-- No. Telp -->
                        <label class="form-label mt-3">No. Telp</label>
                        <div class="input-group mb-1">
                            <span class="input-icon"><i class="bi bi-telephone"></i></span>
                            <input type="text" class="form-control" name="telp"
                                placeholder="Masukkan nomor telepon aktif"
                                maxlength="15" inputmode="numeric" required>
                            <div class="invalid-feedback">No. Telp wajib diisi (maks. 15 digit angka).</div>
                        </div>

                        <!-- Password -->
                        <label class="form-label mt-3">Password</label>
                        <div class="input-group mb-1">
                            <span class="input-icon"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" name="password"
                                placeholder="Masukkan password"
                                minlength="6" maxlength="25" required>
                            <div class="invalid-feedback">Password minimal 6 karakter (maks. 25).</div>
                        </div>

                        <!-- Alamat -->
                        <label class="form-label mt-3">Alamat</label>
                        <div class="input-group mb-1">
                            <span class="input-icon"><i class="bi bi-geo-alt"></i></span>
                            <textarea class="form-control" name="alamat"
                                placeholder="Masukkan alamat lengkap"
                                maxlength="250" required></textarea>
                            <div class="invalid-feedback">Alamat tidak boleh kosong (maks. 250 karakter).</div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary mt-3">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- =========================================================== -->

    <!-- ============ MODAL 1: LUPA PASSWORD (INPUT NIK) ============ -->
    <div class="modal fade" id="fpNikModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:640px">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="form-title">Lupa Password</div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="form-hint">Masukkan NIK yang terdaftar (16 digit).</p>

                    <div id="fpNikAlert" class="alert d-none" role="alert"></div>

                    <form id="fpNikForm" novalidate autocomplete="off">
                        <label class="form-label">NIK</label>
                        <div class="input-group mb-1">
                            <span class="input-icon rounded-start"><i class="bi bi-credit-card-2-front"></i></span>
                            <input type="text" class="form-control"
                                name="nik"
                                placeholder="Masukkan NIK 16 digit"
                                maxlength="16"
                                inputmode="numeric"
                                required>
                            <div class="invalid-feedback">NIK harus 16 digit angka.</div>
                        </div>

                        <div class="text-end mt-3">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Lanjut</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- =========================================================== -->

    <!-- ============ MODAL 2: PASSWORD BARU ============ -->
    <!-- ============ MODAL 2: PASSWORD BARU ============ -->
    <div class="modal fade" id="fpNewPassModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:640px">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="form-title">Buat Password Baru</div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <p class="form-hint">NIK terverifikasi. Silakan buat password baru Anda.</p>

                    <div id="fpNewPassAlert" class="alert d-none" role="alert"></div>

                    <form id="fpNewPassForm" novalidate autocomplete="off">
                        <label class="form-label">Password Baru</label>
                        <div class="input-group mb-1">
                            <span class="input-icon rounded-start"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control"
                                id="fpNewPass1"
                                name="new_password"
                                placeholder="Minimal 6 karakter"
                                minlength="6" maxlength="25" required>
                            <button class="btn btn-outline-secondary" type="button"
                                id="toggleFpPass1"
                                aria-label="Lihat password">
                                <i class="bi bi-eye"></i>
                            </button>
                            <div class="invalid-feedback">Password minimal 6 karakter.</div>
                        </div>

                        <label class="form-label mt-3">Ulangi Password</label>
                        <div class="input-group mb-1">
                            <span class="input-icon rounded-start"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control"
                                id="fpNewPass2"
                                name="confirm_password"
                                placeholder="Ulangi password baru"
                                minlength="6" maxlength="25" required>
                            <button class="btn btn-outline-secondary" type="button"
                                id="toggleFpPass2"
                                aria-label="Lihat password">
                                <i class="bi bi-eye"></i>
                            </button>
                            <div class="invalid-feedback">Konfirmasi password harus sama.</div>
                        </div>

                        <div class="text-end mt-3">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Reset Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================== -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ========= helper =========
        function normalizeUsername(value, max = 15) {
            return (value || '').toLowerCase().replace(/[^a-z0-9]/g, '').slice(0, max);
        }

        function normalizeEmail(value, max = 50) {
            return (value || '').toLowerCase().replace(/\s+/g, '').slice(0, max);
        }

        function attachUsernameCleaner(selector, max = 15) {
            document.querySelectorAll(selector).forEach(function(input) {
                input.addEventListener('input', function() {
                    const cleaned = normalizeUsername(this.value, max);
                    if (this.value !== cleaned) this.value = cleaned;
                });
            });
        }

        function attachEmailCleaner(selector, max = 50) {
            document.querySelectorAll(selector).forEach(function(input) {
                input.addEventListener('input', function() {
                    const cleaned = normalizeEmail(this.value, max);
                    if (this.value !== cleaned) this.value = cleaned;
                });
            });
        }

        // ========= modal daftar =========
        const regModalEl = document.getElementById('regModal');
        const regModal = regModalEl ? new bootstrap.Modal(regModalEl) : null;

        document.getElementById('openRegister')?.addEventListener('click', (e) => {
            e.preventDefault();
            const alertBox = document.getElementById('regAlert');
            if (alertBox) alertBox.className = 'alert d-none';
            const f = document.getElementById('regForm');
            if (f) f.reset();
            document.querySelectorAll('#regForm .form-control, #regForm textarea').forEach(el => el.classList.remove('is-invalid'));
            if (regModal) regModal.show();
        });

        attachUsernameCleaner('[data-username-clean]');
        attachEmailCleaner('[data-email-clean]');

        // Hanya angka untuk telp
        const telpField = document.querySelector('#regForm input[name="telp"]');
        if (telpField) {
            telpField.addEventListener('input', function() {
                this.value = this.value.replace(/\D/g, '').slice(0, 15);
            });
        }

        // Hanya angka untuk NIK (16 digit)
        const nikField = document.querySelector('#regForm input[name="nik"]');
        if (nikField) {
            nikField.addEventListener('input', function() {
                this.value = this.value.replace(/\D/g, '').slice(0, 16);
            });
        }

        // ========= submit pendaftaran via AJAX =========
        document.getElementById('regForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();

            const f = e.target;

            // bersihkan input penting
            const nama = (f.nama_lengkap.value || '').trim();
            const nikInput = f.nik;
            const nikDigits = (nikInput.value || '').replace(/\D/g, '').slice(0, 16);
            nikInput.value = nikDigits;

            f.username.value = normalizeUsername(f.username.value, 15);
            const user = (f.username.value || '').trim();

            f.email.value = normalizeEmail(f.email.value, 50);
            const email = (f.email.value || '').trim();

            const telpInput = f.telp;
            const telpDigits = (telpInput.value || '').replace(/\D/g, '').slice(0, 15);
            telpInput.value = telpDigits;

            const pass = f.password.value || '';
            const alamat = (f.alamat.value || '').trim();

            // validasi
            let bad = false;

            if (!(nama.length >= 3 && nama.length <= 25)) {
                f.nama_lengkap.classList.add('is-invalid');
                bad = true;
            } else f.nama_lengkap.classList.remove('is-invalid');

            if (!(nikDigits.length === 16)) {
                nikInput.classList.add('is-invalid');
                bad = true;
            } else nikInput.classList.remove('is-invalid');

            if (!(user.length >= 3 && user.length <= 15)) {
                f.username.classList.add('is-invalid');
                bad = true;
            } else f.username.classList.remove('is-invalid');

            const emailOk = (email.length > 0 &&
                email.length <= 50 &&
                /^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/.test(email));
            if (!emailOk) {
                f.email.classList.add('is-invalid');
                bad = true;
            } else f.email.classList.remove('is-invalid');

            if (!(telpDigits.length > 0 && telpDigits.length <= 15)) {
                telpInput.classList.add('is-invalid');
                bad = true;
            } else telpInput.classList.remove('is-invalid');

            if (!(pass.length >= 6 && pass.length <= 25)) {
                f.password.classList.add('is-invalid');
                bad = true;
            } else f.password.classList.remove('is-invalid');

            if (!(alamat.length > 0 && alamat.length <= 250)) {
                f.alamat.classList.add('is-invalid');
                bad = true;
            } else f.alamat.classList.remove('is-invalid');

            const alertBox = document.getElementById('regAlert');

            if (bad) {
                if (alertBox) {
                    alertBox.className = 'alert alert-danger';
                    alertBox.textContent = 'Harus mengisi semua kolom pendaftaran dengan benar.';
                }
                return;
            }

            // kirim ke server
            const formData = new FormData(f);
            const res = await fetch('register_masyarakat.php', {
                method: 'POST',
                body: formData
            });

            let data = {};
            try {
                data = await res.json();
            } catch (_) {}

            if (data.ok) {
                if (alertBox) {
                    alertBox.className = 'alert alert-success';
                    alertBox.textContent = data.msg || 'Kamu berhasil mendaftar.';
                }
                document.getElementById('username').value = user;
                setTimeout(() => {
                    if (regModal) regModal.hide();
                }, 900);
            } else {
                if (alertBox) {
                    alertBox.className = 'alert alert-danger';
                    alertBox.textContent = data.msg || 'Pendaftaran gagal. Coba lagi.';
                }
            }
        });

        // ========= validasi login =========
        document.getElementById('loginForm')?.addEventListener('submit', (e) => {
            const u = document.getElementById('username');
            const p = document.getElementById('password');

            u.value = normalizeUsername(u.value, 15);

            let bad = false;
            if (!/^[a-z0-9]{1,15}$/.test(u.value)) {
                u.classList.add('is-invalid');
                bad = true;
            } else u.classList.remove('is-invalid');

            if (!p.value || p.value.length > 25) {
                p.classList.add('is-invalid');
                bad = true;
            } else p.classList.remove('is-invalid');

            if (bad) e.preventDefault();
        });

        // ================== LUPA PASSWORD (PAKAI NIK) ==================
        const fpNikModalEl = document.getElementById('fpNikModal');
        const fpNewPassModalEl = document.getElementById('fpNewPassModal');
        const fpNikModal = fpNikModalEl ? new bootstrap.Modal(fpNikModalEl) : null;
        const fpNewPassModal = fpNewPassModalEl ? new bootstrap.Modal(fpNewPassModalEl) : null;

        document.getElementById('openForgot')?.addEventListener('click', (e) => {
            e.preventDefault();

            const a = document.getElementById('fpNikAlert');
            if (a) a.className = 'alert d-none';

            const f = document.getElementById('fpNikForm');
            if (f) f.reset();

            document.querySelectorAll('#fpNikForm .form-control').forEach(el => el.classList.remove('is-invalid'));

            if (fpNikModal) fpNikModal.show();
        });

        // input NIK lupa password: hanya angka 16 digit
        const fpNikInput = document.querySelector('#fpNikForm input[name="nik"]');
        if (fpNikInput) {
            fpNikInput.addEventListener('input', function() {
                this.value = this.value.replace(/\D/g, '').slice(0, 16);
            });
        }

        // Step 1: cek NIK ke server
        document.getElementById('fpNikForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();

            const f = e.target;
            const nik = (f.nik.value || '').replace(/\D/g, '').slice(0, 16);
            f.nik.value = nik;

            if (nik.length !== 16) {
                f.nik.classList.add('is-invalid');
                return;
            }
            f.nik.classList.remove('is-invalid');

            const alertBox = document.getElementById('fpNikAlert');
            if (alertBox) {
                alertBox.className = 'alert alert-info';
                alertBox.textContent = 'Memeriksa NIK...';
            }

            const fd = new FormData();
            fd.append('nik', nik);

            const res = await fetch('forgot_nik_check.php', {
                method: 'POST',
                body: fd
            });
            let data = {};
            try {
                data = await res.json();
            } catch (_) {}

            if (!data.ok) {
                if (alertBox) {
                    alertBox.className = 'alert alert-danger';
                    alertBox.textContent = data.msg || 'NIK tidak terdaftar.';
                }
                return;
            }

            if (alertBox) {
                alertBox.className = 'alert alert-success';
                alertBox.textContent = data.msg || 'NIK valid. Silakan buat password baru.';
            }

            // pindah ke modal password baru
            setTimeout(() => {
                if (fpNikModal) fpNikModal.hide();

                const a2 = document.getElementById('fpNewPassAlert');
                if (a2) a2.className = 'alert d-none';

                const f2 = document.getElementById('fpNewPassForm');
                if (f2) f2.reset();

                document.querySelectorAll('#fpNewPassForm .form-control').forEach(el => el.classList.remove('is-invalid'));

                if (fpNewPassModal) fpNewPassModal.show();
            }, 250);
        });

        // Step 2: reset password
        document.getElementById('fpNewPassForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();

            const f = e.target;
            const p1 = f.new_password.value || '';
            const p2 = f.confirm_password.value || '';

            let bad = false;

            if (p1.length < 6 || p1.length > 25) {
                f.new_password.classList.add('is-invalid');
                bad = true;
            } else f.new_password.classList.remove('is-invalid');

            if (p2.length < 6 || p2.length > 25 || p2 !== p1) {
                f.confirm_password.classList.add('is-invalid');
                bad = true;
            } else f.confirm_password.classList.remove('is-invalid');

            if (bad) return;

            const alertBox = document.getElementById('fpNewPassAlert');
            if (alertBox) {
                alertBox.className = 'alert alert-info';
                alertBox.textContent = 'Menyimpan password baru...';
            }

            const fd = new FormData();
            fd.append('new_password', p1);

            const res = await fetch('forgot_nik_reset.php', {
                method: 'POST',
                body: fd
            });
            let data = {};
            try {
                data = await res.json();
            } catch (_) {}

            if (!data.ok) {
                if (alertBox) {
                    alertBox.className = 'alert alert-danger';
                    alertBox.textContent = data.msg || 'Gagal mengubah password.';
                }
                return;
            }

            if (alertBox) {
                alertBox.className = 'alert alert-success';
                alertBox.textContent = data.msg || 'Password berhasil diubah. Silakan login.';
            }

            setTimeout(() => {
                if (fpNewPassModal) fpNewPassModal.hide();
            }, 900);
        });

        // ====== Toggle eye (lihat/sembunyikan) untuk reset password ======
        (function() {
            function setupToggle(btnId, inputId) {
                var btn = document.getElementById(btnId);
                var inp = document.getElementById(inputId);
                if (!btn || !inp) return;

                btn.addEventListener('click', function() {
                    var icon = btn.querySelector('i');
                    var isPw = inp.getAttribute('type') === 'password';

                    inp.setAttribute('type', isPw ? 'text' : 'password');

                    if (icon) {
                        icon.className = isPw ? 'bi bi-eye-slash' : 'bi bi-eye';
                    }
                    btn.setAttribute('aria-label', isPw ? 'Sembunyikan password' : 'Lihat password');
                });
            }

            setupToggle('toggleFpPass1', 'fpNewPass1');
            setupToggle('toggleFpPass2', 'fpNewPass2');
        })();
    </script>
</body>

</html>