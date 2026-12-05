<?php /** @var array $artikel @var array $terkait */ ?>
<div class="container mt-4 mb-5">

    <div class="row g-4">
        <!-- Konten utama -->
        <div class="col-lg-8">
            <article class="panel-white">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="tag"><?= e($artikel['nama_kategori'] ?? 'Umum') ?></span>
                    <span class="tag orange"><i
                            class="bi bi-calendar-event me-1"></i><?= tanggal_indo($artikel['tanggal_terbit']) ?></span>
                </div>

                <h1 class="h2 mb-3"><?= e($artikel['judul_artikel']) ?></h1>

                <div class="ratio ratio-article rounded-3 overflow-hidden mb-4">
                    <img src="<?= img_url($artikel['foto_artikel'], 'artikel') ?>"
                        alt="<?= e($artikel['judul_artikel']) ?>" class="img-cover">
                </div>

                <?php
                $isi = $artikel['isi_artikel'] ?? '';
                // Hapus tag <script> saja agar aman, lalu biarkan tag format teks dirender
                $isi = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $isi);
                $isi = strip_tags($isi, '<p><br><h2><h3><strong><b><em><i><u><ul><ol><li><a>');

                $polaSubjudul = [
                    '/^(apa itu|apa saja|mengapa|kenapa|bagaimana|kapan|siapa)\b/iu',
                    '/^(jenis|jenis-jenis|tipe|macam|macam-macam)\b/iu',
                    '/^(penyebab|faktor risiko|gejala|tanda|dampak|manfaat)\b/iu',
                    '/^(cara|langkah|tips|saran|pencegahan|pengobatan|penanganan)\b/iu',
                    '/^(ringkasan|kesimpulan|catatan|penutup)\b/iu',
                ];

                $apakahSubjudul = function (string $teks) use ($polaSubjudul): bool {
                    $teks = trim($teks);
                    if ($teks === '') {
                        return false;
                    }
                    // Abaikan butir daftar bernomor/bullet
                    if (preg_match('/^(\d+[.)]|[-•*])\s/u', $teks)) {
                        return false;
                    }
                    // Batasi panjang agar paragraf panjang tidak ikut ke-bold
                    if (mb_strlen($teks, 'UTF-8') > 110) {
                        return false;
                    }
                    if (str_ends_with($teks, '?') || str_ends_with($teks, ':')) {
                        return true;
                    }
                    if (!str_ends_with($teks, '.')) {
                        foreach ($polaSubjudul as $regex) {
                            if (preg_match($regex, $teks)) {
                                return true;
                            }
                        }
                    }
                    return false;
                };

                // Jika isi berupa teks polos (tanpa tag paragraf/daftar), jadikan paragraf
                if (trim($isi) !== '' && !preg_match('/<(p|br|h2|h3|ul|ol|li)\b/i', $isi)) {
                    $bagian = preg_split('/\R+/', trim($isi), -1, PREG_SPLIT_NO_EMPTY);
                    if (count($bagian) === 1) {
                        // Tidak ada baris baru sama sekali: bagi per 3 kalimat
                        $kalimat = preg_split('/(?<=[.?!])\s+/', $bagian[0]);
                        $bagian  = array_map(fn($g) => implode(' ', $g), array_chunk($kalimat, 3));
                    }
                    $isi = '';
                    foreach ($bagian as $b) {
                        $b = trim($b);
                        $isDaftar = (bool) preg_match('/^(\d+[.)]|[-•*])\s/u', $b);
                        $kelasList = [];
                        if ($isDaftar) {
                            $kelasList[] = 'item-daftar';
                        }
                        if ($apakahSubjudul($b)) {
                            $kelasList[] = 'mt-3 mb-1';
                            $isi .= '<p class="' . implode(' ', $kelasList) . '"><strong>' . e($b) . '</strong></p>';
                        } else {
                            $attrClass = $kelasList ? ' class="' . implode(' ', $kelasList) . '"' : '';
                            $isi .= '<p' . $attrClass . '>' . e($b) . '</p>';
                        }
                    }
                }
                ?>
                <div class="article-body artikel-content">
                    <?= $isi ?>
                </div>

                <hr>
                <div class="d-flex justify-content-start align-items-center flex-wrap gap-2">
                    <a href="<?= BASE_URL ?>/artikel" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Artikel
                    </a>
                </div>
            </article>
        </div>

        <!-- Sidebar -->
        <aside class="col-lg-4">
            <?php if ($terkait): ?>
                <div class="panel-white mb-4">
                    <h5 class="section-title mb-3" style="font-size:1.05rem;">Artikel Terkait</h5>
                    <div class="row g-2 g-lg-3">
                        <?php foreach ($terkait as $t): ?>
                            <div class="col-6 col-lg-12">
                                <a href="<?= BASE_URL ?>/artikel/<?= (int) $t['id_artikel'] ?>"
                                    class="d-flex flex-column flex-lg-row gap-2 gap-lg-3 text-reset h-100">
                                    <div class="terkait-thumb">
                                        <img src="<?= img_url($t['foto_artikel'], 'artikel') ?>" alt="" class="img-cover">
                                    </div>
                                    <div class="lh-sm">
                                        <small class="d-block fw-semibold"><?= e(excerpt($t['judul_artikel'], 55)) ?></small>
                                        <small class="text-muted"><?= tanggal_indo($t['tanggal_terbit']) ?></small>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="tip-box">
                <b><i class="bi bi-lightbulb-fill me-1"></i>Ingat ya!</b><br>
                Informasi di artikel bersifat edukatif. Untuk kondisi kesehatan tertentu,
                tetap konsultasikan dengan dokter atau ahli gizi.
            </div>
        </aside>
    </div>
</div>