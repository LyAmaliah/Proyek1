<?php
/**
 * Detail tempat + menu + ulasan & rating — FR-13.
 * @var array $tempat
 * @var array $menu
 * @var array $ulasan
 * @var array $sebaran
 * @var float|null $rataRata
 * @var int $totalUlasan
 * @var bool $sudahUlas
 */
if (!function_exists('bintang_tampil')) {
    function bintang_tampil($rating): string
    {
        $html = '';
        $r = (int) round((float) $rating);
        for ($i = 1; $i <= 5; $i++) {
            $html .= $i <= $r
                ? '<i class="bi bi-star-fill"></i>'
                : '<i class="bi bi-star muted"></i>';
        }
        return $html;
    }
}
$user = Auth::user();

// Format angka: 12.0 -> "12", 12.5 -> "12.5"
$fmt = fn($v) => rtrim(rtrim(number_format((float) $v, 1), '0'), '.');

// Helper untuk merender 1 kartu menu (dipakai ulang di Best Seller, Post Workout, Pre-Workout, & Kategori)
$renderKartuMenu = function (array $m, string $kategoriFallback, string $colClass = 'col-6 col-md-6') use ($fmt): string {
    $rawKalori  = $m['kalori'] ?? null;
    $adaKalori  = $rawKalori !== null && $rawKalori !== '' && (float) $rawKalori >= 0;
    $adaProtein = (float) ($m['protein'] ?? 0) > 0;
    $adaKarbo   = (float) ($m['karbohidrat'] ?? 0) > 0;
    $adaLemak   = (float) ($m['lemak'] ?? 0) > 0;
    $adaWaktu   = (int) ($m['estimasi_waktu'] ?? 0) > 0;

    $namaKat = trim((string) ($m['nama_kategori'] ?? ''));
    if ($namaKat === '') {
        $namaKat = $kategoriFallback;
    }

    ob_start();
    ?>
    <div class="<?= $colClass ?>">
        <div class="card-soft h-100 menu-card-trigger"
            role="button"
            tabindex="0"
            style="cursor: pointer;"
            data-nama="<?= e($m['nama_menu']) ?>"
            data-kategori="<?= e($namaKat) ?>"
            data-harga="<?= e(rupiah($m['harga'])) ?>"
            data-deskripsi="<?= e($m['deskripsi'] ?? '') ?>"
            data-gambar="<?= e(img_url($m['foto_menu'], 'menu')) ?>"
            data-kalori="<?= $adaKalori ? e($fmt($m['kalori']) . ' kkal') : '' ?>"
            data-protein="<?= $adaProtein ? e($fmt($m['protein']) . ' g') : '' ?>"
            data-karbohidrat="<?= $adaKarbo ? e($fmt($m['karbohidrat']) . ' g') : '' ?>"
            data-lemak="<?= $adaLemak ? e($fmt($m['lemak']) . ' g') : '' ?>"
            data-waktu="<?= $adaWaktu ? e((int) $m['estimasi_waktu'] . ' mnt') : '' ?>">
            <div class="ratio ratio-16x9">
                <img src="<?= img_url($m['foto_menu'], 'menu') ?>"
                    alt="<?= e($m['nama_menu']) ?>" class="img-cover" loading="lazy">
            </div>
            <div class="card-body py-2 px-2 px-md-3">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start gap-1 gap-sm-2 mb-1">
                    <h6 class="mb-0 menu-nama"><?= e($m['nama_menu']) ?></h6>
                    <span class="tag orange text-nowrap menu-harga"><?= rupiah($m['harga']) ?></span>
                </div>
                <p class="text-muted small mb-2 menu-desc"><?= e(excerpt($m['deskripsi'], 70)) ?></p>
                <div class="d-flex flex-wrap gap-1 small menu-tags">
                    <?php if ($adaKalori): ?>
                        <span class="tag orange"><i class="bi bi-fire me-1"></i><?= $fmt($m['kalori']) ?> kkal</span>
                    <?php endif; ?>
                    <?php if ($adaProtein): ?>
                        <span class="tag">P <?= $fmt($m['protein']) ?> g</span>
                    <?php endif; ?>
                    <?php if ($adaKarbo): ?>
                        <span class="tag">K <?= $fmt($m['karbohidrat']) ?> g</span>
                    <?php endif; ?>
                    <?php if ($adaLemak): ?>
                        <span class="tag">L <?= $fmt($m['lemak']) ?> g</span>
                    <?php endif; ?>
                    <?php if ($adaWaktu): ?>
                        <span class="tag gray"><i class="bi bi-clock me-1"></i><?= (int) $m['estimasi_waktu'] ?> mnt</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php
    return (string) ob_get_clean();
};

// Jumlah menu yang tampil per kategori sebelum tombol "Lihat semua"
$batasMenu = 4;

// Kelompokkan menu berdasarkan flag spesial (tanpa duplikasi di tabel menu)
$bestSellerGrouped = [];
$postWorkoutGrouped = [];
$preWorkoutGrouped = [];

foreach (($menu ?? []) as $itemMenu) {
    $katAsli = trim((string) ($itemMenu['nama_kategori'] ?? ''));
    if ($katAsli === '') {
        $katAsli = 'Lainnya';
    }

    if (!empty($itemMenu['is_best_seller']) && (int) $itemMenu['is_best_seller'] === 1) {
        $bestSellerGrouped[$katAsli][] = $itemMenu;
    }
    if (!empty($itemMenu['is_post_workout']) && (int) $itemMenu['is_post_workout'] === 1) {
        $postWorkoutGrouped[$katAsli][] = $itemMenu;
    }
    if (!empty($itemMenu['is_pre_workout']) && (int) $itemMenu['is_pre_workout'] === 1) {
        $preWorkoutGrouped[$katAsli][] = $itemMenu;
    }
}

$telepon = trim((string) ($tempat['telepon'] ?? ''));
$teleponHref = preg_replace('/[^0-9+]/', '', $telepon);

$whatsappRaw = trim((string) ($tempat['whatsapp'] ?? ''));
$whatsappDigits = preg_replace('/\D+/', '', $whatsappRaw);
if ($whatsappDigits !== '' && strpos($whatsappDigits, '0') === 0) {
    $whatsappDigits = '62' . substr($whatsappDigits, 1);
}

$hariUrutan = ['minggu', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];
$namaHariIndo = [
    'senin'  => 'Senin',
    'selasa' => 'Selasa',
    'rabu'   => 'Rabu',
    'kamis'  => 'Kamis',
    'jumat'  => 'Jumat',
    'sabtu'  => 'Sabtu',
    'minggu' => 'Minggu',
];

$defaultJam = [
    'senin'  => ['buka' => '07:00', 'tutup' => '20:30', 'tutup_hari' => false],
    'selasa' => ['buka' => '07:00', 'tutup' => '20:30', 'tutup_hari' => false],
    'rabu'   => ['buka' => '07:00', 'tutup' => '20:30', 'tutup_hari' => false],
    'kamis'  => ['buka' => '07:00', 'tutup' => '20:30', 'tutup_hari' => false],
    'jumat'  => ['buka' => '07:00', 'tutup' => '20:30', 'tutup_hari' => false],
    'sabtu'  => ['buka' => '07:00', 'tutup' => '20:30', 'tutup_hari' => false],
    'minggu' => ['buka' => '07:00', 'tutup' => '20:30', 'tutup_hari' => false],
];

$jamData = $defaultJam;
if (!empty($tempat['jam_operasional'])) {
    $parsedJam = json_decode((string) $tempat['jam_operasional'], true);
    if (is_array($parsedJam)) {
        foreach ($defaultJam as $k => $def) {
            if (isset($parsedJam[$k]) && is_array($parsedJam[$k])) {
                $jamData[$k] = [
                    'buka'       => (string) ($parsedJam[$k]['buka'] ?? $def['buka']),
                    'tutup'      => (string) ($parsedJam[$k]['tutup'] ?? $def['tutup']),
                    'tutup_hari' => !empty($parsedJam[$k]['tutup_hari']),
                ];
            }
        }
    }
}

$formatTitik = static function (string $hhmm): string {
    return str_replace(':', '.', substr(trim($hhmm), 0, 5));
};

$toMenit = static function (string $hhmm): int {
    if (!preg_match('/^(\d{2}):(\d{2})$/', substr(trim($hhmm), 0, 5), $m)) {
        return 0;
    }
    return ((int) $m[1] * 60) + (int) $m[2];
};

$now = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
$hariIniKey = $hariUrutan[(int) $now->format('w')];
$menitSekarang = ((int) $now->format('H') * 60) + (int) $now->format('i');

$hariIniData = $jamData[$hariIniKey] ?? $defaultJam[$hariIniKey];
$bukaStr = (string) ($hariIniData['buka'] ?? '07:00');
$tutupStr = (string) ($hariIniData['tutup'] ?? '20:30');
$tutupHari = !empty($hariIniData['tutup_hari']);

$mBuka = $toMenit($bukaStr);
$mTutup = $toMenit($tutupStr);

if ($tutupHari) {
    $ringkasanStatus = 'Tutup hari ini';
} elseif ($menitSekarang >= $mBuka && $menitSekarang <= $mTutup) {
    $ringkasanStatus = 'Buka · Tutup pukul ' . $formatTitik($tutupStr);
} else {
    $ringkasanStatus = 'Tutup · Buka pukul ' . $formatTitik($bukaStr);
}
?>
<div class="container mt-4 mb-5">

<!-- ===== Header tempat ===== -->
    <div class="panel-white mb-4">
        <div class="row g-0 align-items-stretch">
            <div class="col-lg-5 tempat-header-cover p-3 p-lg-4">
                <div class="tempat-foto-fleksibel rounded-3 overflow-hidden" id="tempatCoverBox">
                    <img src="<?= img_url($tempat['foto_tempat'], 'tempat') ?>"
                        alt="<?= e($tempat['nama_tempat']) ?>" class="img-cover">
                </div>
            </div>
            <div class="col-lg-7 pt-3 px-4 pb-4 d-flex flex-column justify-content-start tempat-detail-besar tempat-detail-rata-atas">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="tag fs-6 px-3 py-1"><i class="bi bi-star-fill text-warning me-1"></i>
                        <?= $rataRata !== null ? e($rataRata) : 'Belum dinilai' ?>
                    </span>
                    <span class="tag gray fs-6 px-3 py-1"><i class="bi bi-chat-dots me-1"></i><?= $totalUlasan ?> ulasan</span>
                    <span class="tag orange fs-6 px-3 py-1"><i class="bi bi-cup-straw me-1"></i><?= count($menu) ?> menu</span>
                </div>

                <h1 class="h1 fw-bold mb-3"><?= e($tempat['nama_tempat']) ?></h1>
                <p class="text-muted mb-2 fs-6"><i class="bi bi-geo-alt-fill text-success me-2"></i><?= e($tempat['alamat']) ?></p>

                <!-- Jam Operasional -->
                <div class="mb-2" id="jamOperasionalWrapper">
                    <button class="btn btn-link p-0 text-decoration-none text-dark d-inline-flex align-items-center gap-2 fs-6"
                        type="button" id="btnToggleJamOperasional" data-bs-toggle="collapse"
                        data-bs-target="#dropdownJamOperasional" aria-expanded="false"
                        aria-controls="dropdownJamOperasional">
                        <i class="bi bi-clock text-success"></i>
                        <span class="fw-semibold"><?= e($ringkasanStatus) ?></span>
                        <i class="bi bi-chevron-down small text-muted" id="iconChevronJam"></i>
                    </button>

                    <div class="collapse mt-2" id="dropdownJamOperasional">
                        <div class="border rounded-3 p-3 bg-light" style="max-width: 340px;">
                            <?php foreach (['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'] as $kHari): ?>
                                <?php
                                $dHari = $jamData[$kHari] ?? $defaultJam[$kHari];
                                $isTutup = !empty($dHari['tutup_hari']);
                                $teksRentang = $isTutup
                                    ? 'Tutup'
                                    : ($formatTitik((string) $dHari['buka']) . '–' . $formatTitik((string) $dHari['tutup']));
                                $isHariIni = ($kHari === $hariIniKey);
                                ?>
                                <div class="d-flex justify-content-between align-items-center small py-1 <?= $isHariIni ? 'fw-semibold text-success' : 'text-muted' ?>">
                                    <span><?= e($namaHariIndo[$kHari]) ?></span>
                                    <span><?= e($teksRentang) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <?php if ($telepon !== ''): ?>
                    <p class="text-muted mb-2 fs-6">
                        <i class="bi bi-telephone-fill text-success me-2"></i>
                        <button type="button"
                            class="btn btn-link p-0 align-baseline text-decoration-none text-muted btn-salin-telepon fs-6"
                            data-telepon="<?= e($telepon) ?>"
                            title="Klik untuk menyalin nomor telepon">
                            <?= e($telepon) ?>
                        </button>
                    </p>
                <?php endif; ?>
                <?php if ($whatsappDigits !== ''): ?>
                    <p class="text-muted mb-3 fs-6">
                        <i class="bi bi-whatsapp text-success me-2"></i>
                        <a href="https://wa.me/<?= e($whatsappDigits) ?>" target="_blank" rel="noopener"
                            class="text-decoration-none text-success fw-semibold">
                            WhatsApp
                        </a>
                    </p>
                <?php endif; ?>

                <p class="mb-4 tempat-deskripsi-teks"><?= nl2br(e($tempat['deskripsi'])) ?></p>

                <?php
                $linkGofood = trim((string) (
                    $tempat['link_gofood']
                    ?? ($tempat['link_goFood']
                    ?? ($tempat['gofood'] ?? ''))
                ));
                ?>

                <div class="d-flex gap-2 flex-wrap tempat-aksi-link">
                    <?php if (!empty($tempat['link_instagram'])): ?>
                        <a href="<?= e($tempat['link_instagram']) ?>" target="_blank" rel="noopener"
                           class="btn btn-outline-success">
                            <i class="bi bi-instagram me-1"></i>Instagram
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($tempat['link_grabfood'])): ?>
                        <a href="<?= e($tempat['link_grabfood']) ?>" target="_blank" rel="noopener"
                           class="btn btn-success">
                            <i class="bi bi-bag-fill me-1"></i>GrabFood
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($tempat['link_shopeefood'])): ?>
                        <a href="<?= e($tempat['link_shopeefood']) ?>" target="_blank" rel="noopener"
                           class="btn btn-outline-success">
                            <i class="bi bi-bag-fill me-1"></i>ShopeeFood
                        </a>
                    <?php endif; ?>
                    <?php if ($linkGofood !== ''): ?>
                        <a href="<?= e($linkGofood) ?>" target="_blank" rel="noopener"
                           class="btn btn-success">
                            <i class="bi bi-bag-fill me-1"></i>GoFood
                        </a>
                    <?php else: ?>
                        <a href="https://gofood.co.id/" target="_blank" rel="noopener"
                           class="btn btn-outline-success">
                            <i class="bi bi-bag-fill me-1"></i>GoFood
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($tempat['link_maps'])): ?>
                        <a href="<?= e($tempat['link_maps']) ?>" target="_blank" rel="noopener"
                           class="btn btn-green fw-semibold">
                            <i class="bi bi-geo-alt me-1"></i>Buka di Google Maps
                        </a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>/tempat" class="btn btn-outline-success">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4 align-items-start">
        <!-- ===== MENU ===== -->
        <div class="col-lg-7">
            <div class="panel-white mb-4">
                <h5 class="section-title mb-3" style="font-size:1.05rem;">
                    <i class="bi bi-bookmark-check me-2"></i>Menu Tersedia
                </h5>

                <?php if (!$menu): ?>
                    <p class="text-muted small mb-0">Belum ada menu terdaftar.</p>
                <?php else: ?>
                    <?php
                    // Kelompokkan menu berdasarkan kategori
                    $grouped = [];
                    foreach ($menu as $m) {
                        $kategori = $m['nama_kategori'] ?? 'Lainnya';
                        $grouped[$kategori][] = $m;
                    }
                    ?>

                    <?php if (count($grouped) > 1): ?>
                        <!-- Filter kategori (chip) -->
                        <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Filter kategori menu">
                            <button type="button" class="filter-chip active" data-filter="semua">
                                Semua <span class="filter-count"><?= count($menu) ?></span>
                            </button>
                            <?php $nChip = 0; foreach ($grouped as $namaKat => $itemKat): $nChip++; ?>
                                <button type="button" class="filter-chip" data-filter="k<?= $nChip ?>">
                                    <?= e($namaKat) ?> <span class="filter-count"><?= count($itemKat) ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- ====== MENU BEST SELLER (DI BAWAH CHIP FILTER) ====== -->
                    <?php if (!empty($bestSellerGrouped)): ?>
                        <div class="mb-5 blok-spesial-menu">
                            <div class="kategori-header d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="kategori-judul mb-0">
                                        <i class="bi bi-award-fill text-warning me-1"></i>Menu Best Seller
                                    </h6>
                                </div>
                            </div>

                            <?php foreach ($bestSellerGrouped as $katBest => $itemsBest): ?>
                                <div class="mb-4">
                                    <div class="mb-2 fw-semibold small text-muted">
                                        <i class="bi bi-tag me-1"></i><?= e($katBest) ?>
                                        <span class="fw-normal">(<?= count($itemsBest) ?> menu)</span>
                                    </div>
                                    <div class="row row-cols-2 row-cols-md-2 g-2 g-md-3">
                                        <?php foreach ($itemsBest as $m): ?>
                                            <?= $renderKartuMenu($m, $katBest) ?>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- ====== MENU POST WORKOUT ====== -->
                    <?php if (!empty($postWorkoutGrouped)): ?>
                        <div class="mb-5 blok-spesial-menu">
                            <div class="kategori-header d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="kategori-judul mb-0">
                                        <i class="bi bi-lightning-charge-fill text-success me-1"></i>Menu Post Workout
                                    </h6>
                                </div>
                            </div>

                            <?php foreach ($postWorkoutGrouped as $katPost => $itemsPost): ?>
                                <div class="mb-4">
                                    <div class="mb-2 fw-semibold small text-muted">
                                        <i class="bi bi-tag me-1"></i><?= e($katPost) ?>
                                        <span class="fw-normal">(<?= count($itemsPost) ?> menu)</span>
                                    </div>
                                    <div class="row row-cols-2 row-cols-md-2 g-2 g-md-3">
                                        <?php foreach ($itemsPost as $m): ?>
                                            <?= $renderKartuMenu($m, $katPost) ?>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- ====== MENU PRE-WORKOUT ====== -->
                    <?php if (!empty($preWorkoutGrouped)): ?>
                        <div class="mb-5 blok-spesial-menu">
                            <div class="kategori-header d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="kategori-judul mb-0">
                                        <i class="bi bi-battery-charging text-primary me-1"></i>Menu Pre-Workout
                                    </h6>
                                </div>
                            </div>

                            <?php foreach ($preWorkoutGrouped as $katPre => $itemsPre): ?>
                                <div class="mb-4">
                                    <div class="mb-2 fw-semibold small text-muted">
                                        <i class="bi bi-tag me-1"></i><?= e($katPre) ?>
                                        <span class="fw-normal">(<?= count($itemsPre) ?> menu)</span>
                                    </div>
                                    <div class="row row-cols-2 row-cols-md-2 g-2 g-md-3">
                                        <?php foreach ($itemsPre as $m): ?>
                                            <?= $renderKartuMenu($m, $katPre) ?>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php
                    $noKat = 0;
                    foreach ($grouped as $kategori => $items):
                        $noKat++;
                        $jumlahItem = count($items);
                        $adaSisa    = $jumlahItem > $batasMenu;
                    ?>
                        <div class="mb-5 menu-kategori" data-kategori="k<?= $noKat ?>">
                            <div class="kategori-header d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="kategori-judul mb-0"><?= e($kategori) ?></h6>
                                    <span class="tag orange"><?= $jumlahItem ?> menu</span>
                                </div>
                                <?php if ($adaSisa): ?>
                                    <button type="button"
                                            class="btn btn-link btn-sm p-0 fw-semibold text-success text-decoration-none text-nowrap btn-toggle-menu"
                                            data-role="atas"
                                            aria-expanded="false">
                                        <span class="toggle-label">Lihat semua</span>
                                        <i class="bi bi-chevron-right ms-1 toggle-icon"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                            <div class="row row-cols-2 row-cols-md-2 g-2 g-md-3">
                                <?php foreach ($items as $idx => $m): ?>
                                    <?php
                                    $sembunyi = $idx >= $batasMenu;
                                    $colClass = 'col-6 col-md-6' . ($sembunyi ? ' menu-extra d-none' : '');
                                    ?>
                                    <?= $renderKartuMenu($m, $kategori, $colClass) ?>
                                <?php endforeach; ?>
                            </div>

                            <?php if ($adaSisa): ?>
                                <div class="text-center mt-3 d-none menu-tutup-wrap">
                                    <button type="button"
                                            class="btn btn-outline-success btn-sm fw-semibold btn-toggle-menu"
                                            data-role="bawah">
                                        Tampilkan lebih sedikit <i class="bi bi-chevron-up ms-1"></i>
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- ===== RATING & DAFTAR ULASAN ===== -->
        <div class="col-lg-5">
            <!-- Ringkasan rating -->
            <div class="panel-white mb-4 text-center">
                <div class="display-3 fw-bold text-success" style="font-size:2.6rem;">
                    <?= $rataRata !== null ? e($rataRata) : '—' ?>
                </div>
                <div class="stars mb-1" style="font-size:1.3rem;"><?= bintang_tampil($rataRata ?? 0) ?></div>
                <small class="text-muted d-block mb-3">Berdasarkan <?= $totalUlasan ?> ulasan</small>

                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <?php $pct = $totalUlasan > 0 ? round($sebaran[$i] / $totalUlasan * 100) : 0; ?>
                    <div class="d-flex align-items-center gap-2 mb-1 small">
                        <span style="width:38px;"><?= $i ?> <i class="bi bi-star-fill text-warning"></i></span>
                        <div class="progress flex-grow-1" style="height:8px;">
                            <div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div>
                        </div>
                        <span class="text-muted" style="width:32px;text-align:right;"><?= $sebaran[$i] ?></span>
                    </div>
                <?php endfor; ?>
            </div>

            <!-- Daftar ulasan -->
            <div class="panel-white mb-4">
                <h5 class="mb-3"><i class="bi bi-chat-left-text me-2 text-success"></i>Ulasan Pengguna</h5>

                <?php if (!$ulasan): ?>
                    <p class="text-muted small mb-0">Belum ada ulasan. Jadilah yang pertama mengulas!</p>
                <?php endif; ?>

                <?php foreach ($ulasan as $u): ?>
                    <div class="border-bottom pb-3 mb-3 <?= $u === end($ulasan) ? 'border-0 mb-0 pb-0' : '' ?>">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="stat-icon" style="width:38px;height:38px;flex:0 0 38px;font-size:1rem;">
                                    <i class="bi bi-person"></i>
                                </span>
                                <div class="lh-sm">
                                    <small class="fw-semibold d-block"><?= e($u['nama_lengkap']) ?></small>
                                    <small class="text-muted"><?= tanggal_indo($u['tanggal_ulasan']) ?></small>
                                </div>
                            </div>
                            <span class="stars small"><?= bintang_tampil($u['rating']) ?></span>
                        </div>
                        <p class="small mt-2 mb-0 text-muted"><?= nl2br(e($u['komentar'])) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- ===== FORM ULASAN (FR-13) ===== -->
            <div class="panel-white">
                <h5 class="section-title mb-3" style="font-size:1.05rem;">
                    <i class="bi bi-pencil-square me-2"></i>Berikan Ulasan &amp; Rating
                </h5>

                <?php if (!$user): ?>
                    <div class="alert alert-light border mb-0">
                        <i class="bi bi-lock me-1 text-success"></i>
                        <a href="<?= BASE_URL ?>/auth/login" class="fw-semibold text-success">Login</a>
                        terlebih dahulu untuk mengirim ulasan.
                    </div>
                <?php else: ?>
                    <form action="<?= BASE_URL ?>/tempat/<?= (int) $tempat['id_tempat'] ?>/ulasan"
                        method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold d-block">Rating Anda</label>
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input class="rating-input" type="radio" name="rating"
                                    id="rating<?= $i ?>" value="<?= $i ?>" <?= $i === 5 ? 'checked' : '' ?>>
                            <?php endfor; ?>
                            <span class="d-inline-flex">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <label class="rating-label <?= $i === 1 ? 'active' : '' ?>"
                                        for="rating<?= $i ?>" data-value="<?= $i ?>" title="<?= $i ?> bintang">
                                        <i class="bi bi-star-fill"></i>
                                    </label>
                                <?php endfor; ?>
                            </span>
                        </div>

                        <div class="mb-3">
                            <label for="komentar" class="form-label small fw-semibold">Komentar</label>
                            <textarea class="form-control" id="komentar" name="komentar" rows="3"
                                    minlength="5" maxlength="500" required
                                    placeholder="Ceritakan pengalamanmu di sini…"></textarea>
                        </div>

                        <button type="submit" class="btn btn-green fw-semibold">
                            <i class="bi bi-send me-1"></i>Kirim Ulasan
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Pop-up Detail Menu (ukuran pas seperti contoh, cukup tombol silang X) -->
<div class="modal fade" id="modalDetailMenu" tabindex="-1" aria-labelledby="modalDetailMenuLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md modal-detail-menu">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <div>
                    <small id="detailMenuKategori" class="text-success fw-semibold d-block"></small>
                    <h5 class="modal-title fw-bold" id="modalDetailMenuLabel">Detail Menu</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 g-md-4 align-items-center">
                    <div class="col-12 col-md-6 text-center bg-light rounded p-2 p-md-3">
                        <img id="detailMenuGambar" src="" alt="" class="img-fluid rounded detail-menu-img">
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h4 id="detailMenuNama" class="fw-bold mb-0 detail-menu-title"></h4>
                            <span id="detailMenuHarga" class="badge bg-warning text-dark text-nowrap detail-menu-harga"></span>
                        </div>

                        <p id="detailMenuDeskripsi" class="text-muted small mb-3 detail-menu-desc"></p>

                        <div class="d-flex flex-wrap gap-1 gap-md-2 small detail-menu-badges">
                            <span class="badge bg-success-subtle text-success border">
                                <i class="bi bi-fire me-1"></i><span id="detailMenuKalori"></span>
                            </span>
                            <span class="badge bg-light text-dark border">P: <span id="detailMenuProtein"></span></span>
                            <span class="badge bg-light text-dark border">K: <span id="detailMenuKarbohidrat"></span></span>
                            <span class="badge bg-light text-dark border">L: <span id="detailMenuLemak"></span></span>
                            <span class="badge bg-light text-secondary border">
                                <i class="bi bi-clock me-1"></i><span id="detailMenuWaktu"></span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<script>
document.addEventListener('DOMContentLoaded', function () {

    // ===== Filter kategori (chip di atas daftar menu) =====
    const chips = document.querySelectorAll('.filter-chip');
    const blokSpesial = document.querySelectorAll('.blok-spesial-menu');
    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            const pilih = this.getAttribute('data-filter');

            chips.forEach(function (c) {
                c.classList.toggle('active', c === chip);
            });

            blokSpesial.forEach(function (blok) {
                blok.classList.toggle('d-none', pilih !== 'semua');
            });

            document.querySelectorAll('.menu-kategori').forEach(function (blok) {
                const cocok = pilih === 'semua' || blok.getAttribute('data-kategori') === pilih;
                blok.classList.toggle('d-none', !cocok);
            });
        });
    });

    // ===== Tombol "Lihat semua" / "Tampilkan lebih sedikit" per kategori =====
    document.querySelectorAll('.btn-toggle-menu').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const kategori = this.closest('.menu-kategori');
            if (!kategori) return;

            const btnAtas = kategori.querySelector('.btn-toggle-menu[data-role="atas"]');
            const wrapBawah = kategori.querySelector('.menu-tutup-wrap');
            const terbuka = btnAtas.getAttribute('aria-expanded') === 'true';

            kategori.querySelectorAll('.menu-extra').forEach(function (el) {
                el.classList.toggle('d-none', terbuka);
            });

            btnAtas.setAttribute('aria-expanded', terbuka ? 'false' : 'true');
            btnAtas.querySelector('.toggle-label').textContent = terbuka ? 'Lihat semua' : 'Sembunyikan';
            const icon = btnAtas.querySelector('.toggle-icon');
            icon.classList.toggle('bi-chevron-right', terbuka);
            icon.classList.toggle('bi-chevron-up', !terbuka);

            if (wrapBawah) wrapBawah.classList.toggle('d-none', terbuka);

            if (terbuka) {
                kategori.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ===== Salin nomor telepon ke clipboard langsung tanpa pop-up =====
    document.querySelectorAll('.btn-salin-telepon').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const nomor = this.getAttribute('data-telepon') || '';
            if (!nomor) return;

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(nomor).catch(function () {
                    salinFallback(nomor);
                });
            } else {
                salinFallback(nomor);
            }
        });
    });

    function salinFallback(teks, callback) {
        const temp = document.createElement('textarea');
        temp.value = teks;
        temp.setAttribute('readonly', '');
        temp.style.position = 'fixed';
        temp.style.left = '-9999px';
        document.body.appendChild(temp);
        temp.select();
        try {
            document.execCommand('copy');
            if (typeof callback === 'function') callback();
        } catch (err) {
            // Abaikan jika gagal
        }
        document.body.removeChild(temp);
    }

    // ===== Toggle Jam Operasional & Tinggi Cover Foto =====
    const btnJam = document.getElementById('btnToggleJamOperasional');
    const panelJam = document.getElementById('dropdownJamOperasional');
    const chevronJam = document.getElementById('iconChevronJam');
    const coverBox = document.getElementById('tempatCoverBox');

    if (panelJam && coverBox) {
        const syncJamCoverUI = function (isOpen) {
            const isSmallScreen = window.innerWidth < 992;

            if (btnJam) {
                btnJam.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            }
            if (chevronJam) {
                chevronJam.classList.toggle('bi-chevron-down', !isOpen);
                chevronJam.classList.toggle('bi-chevron-up', isOpen);
            }

            coverBox.classList.toggle('open', isOpen);

            if (isSmallScreen) {
                coverBox.style.height = isOpen ? '380px' : '220px';
                coverBox.style.minHeight = isOpen ? '380px' : '220px';
            } else {
                coverBox.style.height = '100%';
                coverBox.style.minHeight = '100%';
            }
        };

        syncJamCoverUI(panelJam.classList.contains('show'));

        panelJam.addEventListener('show.bs.collapse', function () { syncJamCoverUI(true); });
        panelJam.addEventListener('shown.bs.collapse', function () { syncJamCoverUI(true); });
        panelJam.addEventListener('hide.bs.collapse', function () { syncJamCoverUI(false); });
        panelJam.addEventListener('hidden.bs.collapse', function () { syncJamCoverUI(false); });

        document.addEventListener('click', function (e) {
            const clickedBtn = e.target.closest('#btnToggleJamOperasional, [data-bs-target="#dropdownJamOperasional"]');
            if (!clickedBtn) return;

            setTimeout(function () {
                const isOpen = panelJam.classList.contains('show') || panelJam.classList.contains('collapsing');
                syncJamCoverUI(isOpen);
            }, 60);
        });

        window.addEventListener('resize', function () {
            syncJamCoverUI(panelJam.classList.contains('show'));
        });
    }

    // ===== Modal detail menu + kunci scroll sampai klik X =====
    const modalEl = document.getElementById('modalDetailMenu');
    if (!modalEl) return;

    const lockScroll = function () {
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
    };

    const unlockScroll = function () {
        document.documentElement.style.overflow = '';
        document.body.style.overflow = '';
    };

    function setBadge(id, value) {
        const el = document.getElementById(id);
        if (!el) return;
        el.textContent = value || '';
        const badge = el.closest('.badge');
        if (badge) badge.style.display = value ? '' : 'none';
    }

    function isiModalDariTrigger(trigger) {
        if (!trigger) return;

        const nama = trigger.getAttribute('data-nama') || 'Detail Menu';
        const gambar = trigger.getAttribute('data-gambar') || '';
        const imgEl = document.getElementById('detailMenuGambar');

        document.getElementById('detailMenuKategori').textContent = trigger.getAttribute('data-kategori') || '';
        document.getElementById('modalDetailMenuLabel').textContent = nama;
        document.getElementById('detailMenuNama').textContent = nama;
        document.getElementById('detailMenuHarga').textContent = trigger.getAttribute('data-harga') || '';
        document.getElementById('detailMenuDeskripsi').textContent = trigger.getAttribute('data-deskripsi') || 'Tidak ada deskripsi tambahan untuk menu ini.';

        setBadge('detailMenuKalori', trigger.getAttribute('data-kalori'));
        setBadge('detailMenuProtein', trigger.getAttribute('data-protein'));
        setBadge('detailMenuKarbohidrat', trigger.getAttribute('data-karbohidrat'));
        setBadge('detailMenuLemak', trigger.getAttribute('data-lemak'));
        setBadge('detailMenuWaktu', trigger.getAttribute('data-waktu'));

        imgEl.src = gambar;
        imgEl.alt = nama;
    }

    modalEl.addEventListener('show.bs.modal', lockScroll);
    modalEl.addEventListener('shown.bs.modal', lockScroll);
    modalEl.addEventListener('hidden.bs.modal', unlockScroll);

    document.querySelectorAll('.menu-card-trigger').forEach(function (card) {
        card.addEventListener('click', function () {
            isiModalDariTrigger(this);
            lockScroll();
            if (window.bootstrap && typeof window.bootstrap.Modal === 'function') {
                const instance = window.bootstrap.Modal.getOrCreateInstance(modalEl);
                instance.show();
            }
        });

        card.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    });
});
</script>
