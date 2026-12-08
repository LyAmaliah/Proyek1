<?php
/**
 * Controller lupa password — reset lewat link email (token berlaku 1 jam).
 */
class PasswordController extends Controller
{
    /** Form input email. */
    public function lupa(): void
    {
        if (Auth::check()) {
            $this->redirect(BASE_URL . '/');
        }

        $this->view('auth/lupa_password', [
            'pageTitle' => 'Lupa Password',
            'activeNav' => 'login',
        ]);
    }

    /** Proses: buat token lalu kirim link ke email. */
    public function kirim(): void
    {
        verify_csrf();

        $email = mb_strtolower($this->input('email'));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            set_flash('danger', 'Format email tidak valid.');
            $this->redirect(BASE_URL . '/auth/lupa-password');
        }

        $pesanUmum = 'Jika email terdaftar, link reset password sudah dikirim. Cek inbox atau folder spam.';
        $user = User::findByEmail($email);

        // Akun admin tidak bisa reset lewat fitur ini
        if (!$user || ($user['role'] ?? '') !== 'user') {
            set_flash('success', $pesanUmum);
            $this->redirect(BASE_URL . '/auth/lupa-password');
        }

        $token = PasswordReset::buat($email);
        $link  = $this->baseUrlLengkap() . '/auth/reset-password/' . $token;

        $isi = "Halo " . ($user['nama_lengkap'] ?? $user['username']) . ",\n\n"
             . "Kami menerima permintaan reset password akun " . APP_NAME . " kamu.\n"
             . "Klik link berikut untuk membuat password baru (berlaku 1 jam):\n\n"
             . $link . "\n\n"
             . "Jika kamu tidak merasa memintanya, abaikan email ini.";

        $terkirim = Mailer::kirim($email, 'Reset Password ' . APP_NAME, $isi);

        // Fallback khusus localhost: tampilkan link langsung (mail() XAMPP umumnya tidak jalan)
        if (!$terkirim && $this->isLocalhost()) {
            set_flash(
                'warning',
                'Mode lokal: email tidak terkirim. Gunakan link ini untuk testing: '
                . '<a href="' . htmlspecialchars($link) . '">Buka link reset</a>'
            );
        } else {
            set_flash('success', $pesanUmum);
        }

        $this->redirect(BASE_URL . '/auth/lupa-password');
    }

    /** Form password baru. */
    public function formReset(string $token): void
    {
        $this->view('auth/reset_password', [
            'pageTitle' => 'Reset Password',
            'activeNav' => 'login',
            'token'     => $token,
            'valid'     => PasswordReset::cari($token) !== null,
        ]);
    }

    /** Simpan password baru. */
    public function reset(string $token): void
    {
        verify_csrf();

        $data = PasswordReset::cari($token);
        if (!$data) {
            set_flash('danger', 'Link tidak valid atau sudah kedaluwarsa. Silakan minta link baru.');
            $this->redirect(BASE_URL . '/auth/lupa-password');
        }

        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['password_confirm'] ?? '');

        if (strlen($password) < 6) {
            set_flash('danger', 'Password minimal 6 karakter.');
            $this->redirect(BASE_URL . '/auth/reset-password/' . $token);
        }
        if ($password !== $confirm) {
            set_flash('danger', 'Konfirmasi password tidak sama.');
            $this->redirect(BASE_URL . '/auth/reset-password/' . $token);
        }

        $user = User::findByEmail($data['email']);
        if (!$user) {
            set_flash('danger', 'Akun tidak ditemukan.');
            $this->redirect(BASE_URL . '/auth/lupa-password');
        }

        User::update((int) $user['id_pengguna'], [
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        PasswordReset::hapusByEmail($data['email']); // token hanya bisa dipakai sekali

        set_flash('success', 'Password berhasil diubah. Silakan login dengan password baru.');
        $this->redirect(BASE_URL . '/auth/login');
    }

    private function baseUrlLengkap(): string
    {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $https . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . BASE_URL;
    }

    private function isLocalhost(): bool
    {
        $host = explode(':', $_SERVER['HTTP_HOST'] ?? '')[0];
        return in_array($host, ['localhost', '127.0.0.1'], true);
    }
}