<?php
/**
 * Pengirim email sederhana (mail() bawaan PHP).
 * Di localhost/XAMPP biasanya gagal, jadi pemanggil menyediakan fallback.
 */
class Mailer
{
    public static function kirim(string $tujuan, string $subjek, string $isi): bool
    {
        $host = preg_replace('/^www\./', '', explode(':', $_SERVER['HTTP_HOST'] ?? 'localhost')[0]);
        $dari = 'no-reply@' . $host;

        $headers  = "From: " . APP_NAME . " <$dari>\r\n";
        $headers .= "Reply-To: $dari\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        return @mail($tujuan, $subjek, $isi, $headers);
    }
}