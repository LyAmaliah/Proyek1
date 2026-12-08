<?php
/** Model untuk tabel `resep`. */
class Resep extends Model
{
    protected static string $table = 'resep';
    protected static string $primaryKey = 'id_resep';

    /**
     * Daftar kategori: kunci (disimpan di DB) => label (ditampilkan).
     * Mau tambah kategori baru? Cukup tambah satu baris di sini.
     */
    public const KATEGORI = [
        'makanan' => 'Makanan',
        'minuman' => 'Minuman',
    ];

    /**
     * Pencarian & filter resep (FR-12).
     *
     * @param string|null $status       'dipublikasikan' | 'draft' | null (semua)
     * @param int|null    $maksWaktu    batas waktu masak (menit)
     * @param string|null $urutanKalori 'terendah' | 'tertinggi' | null
     * @param string|null $kategori     kunci dari self::KATEGORI | null (semua)
     */
    public static function cari(
        ?string $q = null,
        ?string $status = 'dipublikasikan',
        ?int $maksWaktu = null,
        ?string $urutanKalori = null,
        ?string $kategori = null
    ): array {
        $sql = 'SELECT r.*, ad.nama_lengkap AS penulis
                FROM resep r
                LEFT JOIN users ad ON ad.id_pengguna = r.id_admin';
        $where = [];
        $params = [];

        $keyword = $q !== null ? trim($q) : '';
        if ($keyword !== '') {
            $where[] = 'r.judul_resep LIKE ?';
            $params[] = "%{$keyword}%";
        }
        if ($status !== null && $status !== '') {
            $where[] = 'r.status_publikasi = ?';
            $params[] = $status;
        }
        if ($maksWaktu) {
            $where[] = 'r.waktu_masak <= ?';
            $params[] = $maksWaktu;
        }
        if ($kategori !== null && $kategori !== '') {
            $where[] = 'r.kategori = ?';
            $params[] = $kategori;
        }
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        if ($urutanKalori === 'terendah') {
            $sql .= ' ORDER BY r.total_kalori ASC, r.id_resep ASC';
        } elseif ($urutanKalori === 'tertinggi') {
            $sql .= ' ORDER BY r.total_kalori DESC, r.id_resep ASC';
        } else {
            $sql .= ' ORDER BY r.id_resep ASC';
        }

        $st = static::db()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /** Detail 1 resep. */
    public static function detail(int $id): ?array
    {
        $st = static::db()->prepare('SELECT * FROM resep WHERE id_resep = ? LIMIT 1');
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    /** Resep terbaru yang dipublikasikan (beranda). */
    public static function terbaru(int $limit = 3): array
    {
        $rows = static::cari(null, 'dipublikasikan');
        return $rows ? array_slice($rows, 0, $limit) : [];
    }
}