<div class="auth-wrap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <div class="auth-card">
                    <div class="text-center mb-4">
                        <img src="<?= BASE_URL ?>/uploads/logo/logo_healthyhabit.png" alt="Logo HealthyHabit" width="52"
                            height="52" class="d-inline-block mb-2" style="object-fit: contain;">
                        <h2 class="h4 mb-1">Lupa Password?</h2>
                        <p class="text-muted small mb-0">
                            Masukkan email akunmu. Kami kirim link untuk membuat password baru.
                        </p>
                    </div>

                    <form action="<?= BASE_URL ?>/auth/lupa-password" method="post" autocomplete="off">
                        <?= csrf_field() ?>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="nama@email.com" required autofocus>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-green w-100 fw-semibold py-2">
                            <i class="bi bi-send me-1"></i>Kirim Link Reset
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="<?= BASE_URL ?>/auth/login" class="small fw-semibold">
                            <i class="bi bi-arrow-left me-1"></i>Kembali ke login
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>