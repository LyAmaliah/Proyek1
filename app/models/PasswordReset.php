<?php
/** Model token reset password. Token disimpan dalam bentuk hash (SHA-256). */
class PasswordReset extends Model
{
    protected static string $table = 'password_resets';
    protected static string $primaryKey = 'id';

    /** Buat token baru untuk email (token lama dihapus). Mengembalikan token asli. */
    public static function buat(string $email, int $detik = 3600): string
    {
        static::hapusByEmail($email);

        $token = bin2hex(random_bytes(32));
        $st = static::db()->prepare(
            'INSERT INTO password_resets (email, token_hash, expires_at) VALUES (?, ?, ?)'
        );
        $st->execute([
            $email,
            hash('sha256', $token),
            date('Y-m-d H:i:s', time() + $detik),
        ]);

        return $token;
    }

    /** Cari token yang masih berlaku. */
    public static function cari(string $token): ?array
    {
        $st = static::db()->prepare(
            'SELECT * FROM password_resets WHERE token_hash = ? AND expires_at > ? LIMIT 1'
        );
        $st->execute([hash('sha256', $token), date('Y-m-d H:i:s')]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function hapusByEmail(string $email): void
    {
        static::db()->prepare('DELETE FROM password_resets WHERE email = ?')->execute([$email]);
    }
}