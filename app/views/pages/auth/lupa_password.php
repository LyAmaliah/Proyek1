<div class="container py-5" style="max-width:450px;">
  <div class="card shadow-sm border-0">
    <div class="card-body p-4">
      <h4 class="mb-2">Lupa Password</h4>
      <p class="text-muted small">
        Masukkan email akunmu. Kami kirim link untuk membuat password baru.
      </p>

      <form method="POST" action="<?= BASE_URL ?>/auth/lupa-password">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required autofocus>
        </div>
        <button class="btn btn-success w-100">Kirim Link Reset</button>
      </form>

      <div class="text-center mt-3">
        <a href="<?= BASE_URL ?>/auth/login" class="small text-success">Kembali ke login</a>
      </div>
    </div>
  </div>
</div>