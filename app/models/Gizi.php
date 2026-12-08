<?php
class Gizi extends Model
{
    protected static string $table = 'kandungan_gizi';
    protected static string $primaryKey = 'id_gizi';

    public static function cari(?string $q = null, ?string $kategori = null): array
    {
        $sql = 'SELECT * FROM kandungan_gizi';
        $where = [];
        $params = [];

        if ($q !== null && $q !== '') {
            $where[] = 'nama_makanan_minuman LIKE ?';
            $params[] = "%$q%";
        }
        if ($kategori !== null && $kategori !== '') {
            $where[] = 'kategori = ?';
            $params[] = $kategori;
        }
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY id_gizi ASC';

        $st = static::db()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function cariDenganApi(string $q, ?string $kategori = null, ?string &$apiError = null): array
    {
        $cleanQ = strtolower(trim($q));
        $hasilLokal = static::cari($q ?: null, $kategori ?: null);

        if ($cleanQ === '') {
            return $hasilLokal;
        }

        if (class_exists('FatSecretService')) {
            $fatsecret = new FatSecretService();
            if ($fatsecret->isConfigured()) {
                try {
                    $res = $fatsecret->searchFoods($q, 0, 30);
                    $rawFoods = $res['foods'] ?? [];

                    usort($rawFoods, function ($a, $b) {
                        $aGen = (($a['food_type'] ?? '') === 'Generic') ? 0 : 1;
                        $bGen = (($b['food_type'] ?? '') === 'Generic') ? 0 : 1;
                        return $aGen <=> $bGen;
                    });

                    $sudahAda = [];
                    foreach ($hasilLokal as $lokal) {
                        $sudahAda[strtolower(trim($lokal['nama_makanan_minuman']))] = true;
                    }

                    $kataKunci = array_values(array_filter(
                        preg_split('/\s+/', $cleanQ),
                        fn($w) => strlen($w) >= 2
                    ));

                    foreach ($rawFoods as $item) {
                        $namaAsli = trim($item['food_name'] ?? '');
                        if ($namaAsli === '') {
                            continue;
                        }

                        if (preg_match('/\b(protein shake|meal replacement|supplement|powder|capsule|whey|creatine|pre-workout)\b/i', $namaAsli)) {
                            continue;
                        }

                        $isGeneric = (($item['food_type'] ?? 'Generic') === 'Generic');
                        $namaTampil = (!$isGeneric && !empty($item['brand_name']))
                            ? $namaAsli . ' (' . trim($item['brand_name']) . ')'
                            : $namaAsli;

                        $namaLower = strtolower($namaTampil);
                        $cocok = empty($kataKunci);
                        foreach ($kataKunci as $w) {
                            if (str_contains($namaLower, $w)) {
                                $cocok = true;
                                break;
                            }
                        }
                        if (!$cocok) {
                            continue;
                        }

                        $kat = static::deteksiKategori($namaTampil, $item['raw_portion'] ?? '');
                        if ($kategori !== null && $kategori !== '' && $kat !== $kategori) {
                            continue;
                        }

                        $namaFix = mb_substr($namaTampil, 0, 120);
                        $kunciNama = strtolower($namaFix);
                        if (isset($sudahAda[$kunciNama])) {
                            continue;
                        }
                        $sudahAda[$kunciNama] = true;

                        $rowBaru = [
                            'id_gizi'              => 'fs_' . ($item['food_id'] ?? uniqid()),
                            'nama_makanan_minuman' => $namaFix,
                            'kategori'             => $kat,
                            'porsi'                => ($kat === 'Minuman') ? '100 ml' : '100 gram',
                            'kalori'               => (float) $item['kalori'],
                            'karbohidrat'          => (float) $item['karbohidrat'],
                            'protein'              => (float) $item['protein'],
                            'lemak'                => (float) $item['lemak'],
                            'sumber'               => 'fatsecret',
                        ];

                        try {
                            $cek = static::where('nama_makanan_minuman', $namaFix);
                            if (empty($cek)) {
                                $newId = static::insert([
                                    'id_admin'             => null,
                                    'nama_makanan_minuman' => $rowBaru['nama_makanan_minuman'],
                                    'kategori'             => $rowBaru['kategori'],
                                    'porsi'                => $rowBaru['porsi'],
                                    'kalori'               => $rowBaru['kalori'],
                                    'karbohidrat'          => $rowBaru['karbohidrat'],
                                    'protein'              => $rowBaru['protein'],
                                    'lemak'                => $rowBaru['lemak'],
                                ]);
                                if ($newId) {
                                    $rowBaru['id_gizi'] = $newId;
                                }
                            }
                        } catch (Throwable $dbErr) {
                        }

                        $hasilLokal[] = $rowBaru;
                    }
                } catch (Throwable $e) {
                    $apiError = $e->getMessage();
                }
            }
        }

        return $hasilLokal;
    }

    public static function deteksiKategori(string $nama, string $rawPortion = ''): string
    {
        if ($rawPortion !== '' && preg_match('/\b(ml|fl\s*oz|cup|glass|bottle|can)\b/i', $rawPortion)) {
            return 'Minuman';
        }

        if (preg_match('/\b(es|ice|iced|jus|juice|kopi|coffee|teh|tea|susu|milk|air|water|drink|beverage|minuman|smoothie|latte|soda|boba|jamu|wedang)\b/i', $nama)) {
            return 'Minuman';
        }

        return 'Makanan';
    }

    public static function daftarKategori(): array
    {
        $rows = static::db()->query(
            'SELECT DISTINCT kategori FROM kandungan_gizi ORDER BY kategori'
        )->fetchAll();
        return array_column($rows, 'kategori') ?: ['Makanan', 'Minuman'];
    }
}