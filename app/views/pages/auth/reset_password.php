<?php
/**
 * @var string $token
 * @var bool   $valid
 */
?>
<div class="container py-5" style="max-width:450px;">
  <div class="card shadow-sm border-0">
    <div class="card-body p-4">
      <h4 class="mb-3">Buat Password Baru</h4>

      <?php if (!$valid): ?>
        <div class="alert alert-danger">Link tidak valid atau sudah kedaluwarsa.</div>
        <a href="<?= BASE_URL ?>/auth/lupa-password" class="btn btn-outline-success w-100">
          Minta link baru
        </a>
      <?php else: ?>
        <form method="POST" action="<?= BASE_URL ?>/auth/reset-password/<?= htmlspecialchars($token) ?>">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Password baru</label>
            <input type="password" name="password" class="form-control" required minlength="6">
          </div>
          <div class="mb-3">
            <label class="form-label">Konfirmasi password</label>
            <input type="password" name="password_confirm" class="form-control" required>
          </div>
          <button class="btn btn-success w-100">Simpan Password</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>