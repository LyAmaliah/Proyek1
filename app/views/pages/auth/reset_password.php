<?php
/**
 * @var string $token
 * @var bool   $valid
 */
?>
<div class="auth-wrap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <div class="auth-card">
                    <div class="text-center mb-4">
                        <img src="<?= BASE_URL ?>/uploads/logo/logo_healthyhabit.png" alt="Logo HealthyHabit" width="52"
                            height="52" class="d-inline-block mb-2" style="object-fit: contain;">
                        <h2 class="h4 mb-1">Buat Password Baru</h2>
                        <?php if ($valid): ?>
                            <p class="text-muted small mb-0">Masukkan password baru untuk akunmu.</p>
                        <?php endif; ?>
                    </div>

                    <?php if (!$valid): ?>
                        <div class="alert alert-danger small">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Link tidak valid atau sudah kedaluwarsa.
                        </div>
                        <a href="<?= BASE_URL ?>/auth/lupa-password" class="btn btn-green w-100 fw-semibold py-2">
                            <i class="bi bi-arrow-repeat me-1"></i>Minta Link Baru
                        </a>
                    <?php else: ?>
                        <form action="<?= BASE_URL ?>/auth/reset-password/<?= e($token) ?>" method="post"
                            autocomplete="off">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Password Baru</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password"
                                        minlength="6" placeholder="minimal 6 karakter" required autofocus>
                                    <button class="input-group-text bg-white" type="button" id="togglePassword"
                                        aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password_confirm" class="form-label fw-semibold">Ulangi Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" class="form-control" id="password_confirm"
                                        name="password_confirm" minlength="6" placeholder="ketik ulang password" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-green w-100 fw-semibold py-2">
                                <i class="bi bi-check2-circle me-1"></i>Simpan Password
                            </button>
                        </form>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    // Tampilkan/sembunyikan password
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        const pwd = document.getElementById('password');
        const icon = this.querySelector('i');
        const tampil = pwd.type === 'password';
        pwd.type = tampil ? 'text' : 'password';
        icon.className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
</script>