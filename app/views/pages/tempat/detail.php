<?php
/**
 * Detail tempat + menu + ulasan & rating — FR-13.
 * @var array $tempat @var array $menu @var array $ulasan @var array $sebaran
 * @var float|null $rataRata @var int $totalUlasan @var bool $sudahUlas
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

// Jumlah menu yang tampil per kategori sebelum tombol "Lihat semua"
$batasMenu = 4;
?>
<style>
    /* Header kategori menu */
    .kategori-header {
        background: rgba(25, 135, 84, .12);
        border-left: 5px solid #198754;
        border-radius: .6rem;
        padding: .6rem .9rem;
    }
    .kategori-icon {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: .5rem;
        background: #198754;
        color: #fff;
        font-size: 1rem;
    }
    .kategori-judul {
        font-size: 1.15rem;
        font-weight: 800;
        color: #14532d;
    }
</style>
<div class="container mt-4 mb-5">

    <!-- ===== Header tempat ===== -->
    <div class="panel-white overflow-hidden mb-4">
        <div class="row g-0">
            <div class="col-lg-5">
                <div class="ratio ratio-16x10 h-100">
                    <img src="<?= img_url($tempat['foto_tempat'], 'tempat') ?>"
                        alt="<?= e($tempat['nama_tempat']) ?>" class="img-cover">
                </div>
            </div>
            <div class="col-lg-7 p-4">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="tag"><i class="bi bi-star-fill text-warning me-1"></i>
                        <?= $rataRata !== null ? e($rataRata) : 'Belum dinilai' ?>
                    </span>
                    <span class="tag gray"><i class="bi bi-chat-dots me-1"></i><?= $totalUlasan ?> ulasan</span>
                    <span class="tag orange"><i class="bi bi-cup-straw me-1"></i><?= count($menu) ?> menu</span>
                </div>

                <h1 class="h2 mb-3"><?= e($tempat['nama_tempat']) ?></h1>
                <p class="text-muted mb-2"><i class="bi bi-geo-alt-fill text-success me-2"></i><?= e($tempat['alamat']) ?></p>
                <?php if ($tempat['kontak']): ?>
                    <p class="text-muted mb-2"><i class="bi bi-telephone-fill text-success me-2"></i><?= e($tempat['kontak']) ?></p>
                <?php endif; ?>
                <p class="mb-3"><?= nl2br(e($tempat['deskripsi'])) ?></p>

                <div class="d-flex gap-2 flex-wrap">
                    <?php if ($tempat['link_instagram']): ?>
                        <a href="<?= e($tempat['link_instagram']) ?>" target="_blank" rel="noopener"
                        class="btn btn-outline-success btn-sm">
                            <i class="bi bi-instagram me-1"></i>Instagram
                        </a>
                    <?php endif; ?>
                    <?php if ($tempat['link_grabfood']): ?>
                        <a href="<?= e($tempat['link_grabfood']) ?>" target="_blank" rel="noopener"
                        class="btn btn-success btn-sm">
                            <i class="bi bi-bag-fill me-1"></i>GrabFood
                        </a>
                    <?php endif; ?>
                    <?php if ($tempat['link_shopeefood']): ?>
                        <a href="<?= e($tempat['link_shopeefood']) ?>" target="_blank" rel="noopener"
                        class="btn btn-outline-success btn-sm">
                            <i class="bi bi-bag-fill me-1"></i>ShopeeFood
                        </a>
                    <?php endif; ?>
                    <?php if ($tempat['link_gofood']): ?>
                        <a href="<?= e($tempat['link_gofood']) ?>" target="_blank" rel="noopener"
                        class="btn btn-success btn-sm">
                            <i class="bi bi-bag-fill me-1"></i>GoFood
                        </a>
                    <?php endif; ?>
                    <?php if ($tempat['link_maps']): ?>
                        <a href="<?= e($tempat['link_maps']) ?>" target="_blank" rel="noopener"
                        class="btn btn-green fw-semibold btn-sm">
                            <i class="bi bi-geo-alt me-1"></i>Buka di Google Maps
                        </a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>/tempat" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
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
                    // Kelompokkan menu Best Seller berdasarkan kategori aslinya
                    $bestSellerGrouped = [];
                    foreach ($menu as $m) {
                        if (!empty($m['is_best_seller'])) {
                            $katBest = $m['nama_kategori'] ?? 'Lainnya';
                            $bestSellerGrouped[$katBest][] = $m;
                        }
                    }
                    ?>

                    <?php if (!empty($bestSellerGrouped)): ?>
                        <div class="mb-4 pb-2 border-bottom">
                            <h6 class="mb-3 text-success fw-bold">
                                <i class="bi bi-award-fill me-1"></i>Best Seller
                            </h6>

                            <?php foreach ($bestSellerGrouped as $kategoriBest => $itemsBest): ?>
                                <div class="mb-3">
                                    <div class="mb-2 fw-semibold small text-muted">
                                        <i class="bi bi-tag me-1"></i><?= e($kategoriBest) ?>
                                        <span class="fw-normal">(<?= count($itemsBest) ?> menu)</span>
                                    </div>
                                    <div class="row g-3">
                                        <?php foreach ($itemsBest as $m): ?>
                                            <?php
                                            $rawKalori = $m['kalori'] ?? null;
                                            $adaKalori = (float) ($m['kalori'] ?? 0) > 0;
                                            $adaProtein = (float) ($m['protein'] ?? 0) > 0;
                                            $adaKarbo   = (float) ($m['karbohidrat'] ?? 0) > 0;
                                            $adaLemak   = (float) ($m['lemak'] ?? 0) > 0;
                                            $adaWaktu   = (int) ($m['estimasi_waktu'] ?? 0) > 0;
                                            ?>
                                            <div class="col-md-6">
                                                <div class="card-soft h-100 menu-card-trigger"
                                                    role="button"
                                                    tabindex="0"
                                                    style="cursor: pointer;"
                                                    data-nama="<?= e($m['nama_menu']) ?>"
                                                    data-kategori="<?= e($m['nama_kategori'] ?? $kategoriBest) ?>"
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
                                                    <div class="card-body py-2">
                                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                                            <h6 class="mb-1"><?= e($m['nama_menu']) ?></h6>
                                                            <span class="tag orange text-nowrap"><?= rupiah($m['harga']) ?></span>
                                                        </div>
                                                        <p class="text-muted small mb-2"><?= e(excerpt($m['deskripsi'], 70)) ?></p>
                                                        <div class="d-flex flex-wrap gap-1 small">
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
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php
                    // Kelompokkan menu Post Workout berdasarkan kategori aslinya
                    $postWorkoutGrouped = [];
                    foreach ($menu as $m) {
                        if (!empty($m['is_post_workout'])) {
                            $katPost = $m['nama_kategori'] ?? 'Lainnya';
                            $postWorkoutGrouped[$katPost][] = $m;
                        }
                    }
                    ?>

                    <?php if (!empty($postWorkoutGrouped)): ?>
                        <div class="mb-4 pb-2 border-bottom">
                            <h6 class="mb-3 text-success fw-bold">
                                <i class="bi bi-lightning-charge-fill me-1"></i>Post Workout
                            </h6>

                            <?php foreach ($postWorkoutGrouped as $kategoriPost => $itemsPost): ?>
                                <div class="mb-3">
                                    <div class="mb-2 fw-semibold small text-muted">
                                        <i class="bi bi-tag me-1"></i><?= e($kategoriPost) ?>
                                        <span class="fw-normal">(<?= count($itemsPost) ?> menu)</span>
                                    </div>
                                    <div class="row g-3">
                                        <?php foreach ($itemsPost as $m): ?>
                                            <?php
                                            $adaKalori  = (float) ($m['kalori'] ?? 0) > 0;
                                            $adaProtein = (float) ($m['protein'] ?? 0) > 0;
                                            $adaKarbo   = (float) ($m['karbohidrat'] ?? 0) > 0;
                                            $adaLemak   = (float) ($m['lemak'] ?? 0) > 0;
                                            $adaWaktu   = (int) ($m['estimasi_waktu'] ?? 0) > 0;
                                            ?>
                                            <div class="col-md-6">
                                                <div class="card-soft h-100 menu-card-trigger"
                                                    role="button"
                                                    tabindex="0"
                                                    style="cursor: pointer;"
                                                    data-nama="<?= e($m['nama_menu']) ?>"
                                                    data-kategori="<?= e($m['nama_kategori'] ?? $kategoriPost) ?>"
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
                                                    <div class="card-body py-2">
                                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                                            <h6 class="mb-1"><?= e($m['nama_menu']) ?></h6>
                                                            <span class="tag orange text-nowrap"><?= rupiah($m['harga']) ?></span>
                                                        </div>
                                                        <p class="text-muted small mb-2"><?= e(excerpt($m['deskripsi'], 70)) ?></p>
                                                        <div class="d-flex flex-wrap gap-1 small">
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
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php
                    // Kelompokkan menu berdasarkan kategori
                    $grouped = [];
                    foreach ($menu as $m) {
                        $kategori = $m['nama_kategori'] ?? 'Lainnya';
                        $grouped[$kategori][] = $m;
                    }
                    foreach ($grouped as $kategori => $items):
                        $jumlahItem = count($items);
                        $adaSisa    = $jumlahItem > $batasMenu;
                    ?>
                        <div class="mb-5 menu-kategori">
                            <div class="kategori-header d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="kategori-icon"><i class="bi bi-tag-fill"></i></span>
                                    <h6 class="kategori-judul mb-0"><?= e($kategori) ?></h6>
                                    <span class="tag"><?= $jumlahItem ?> menu</span>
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
                            <div class="row g-3">
                                <?php foreach ($items as $idx => $m): ?>
                                    <?php
                                    // Hanya tampilkan data gizi yang terisi dan lebih dari 0
                                    $adaKalori  = (float) ($m['kalori'] ?? 0) > 0;
                                    $adaProtein = (float) ($m['protein'] ?? 0) > 0;
                                    $adaKarbo   = (float) ($m['karbohidrat'] ?? 0) > 0;
                                    $adaLemak   = (float) ($m['lemak'] ?? 0) > 0;
                                    $adaWaktu   = (int) ($m['estimasi_waktu'] ?? 0) > 0;

                                    // Menu di atas batas disembunyikan dulu
                                    $sembunyi = $idx >= $batasMenu;
                                    ?>
                                    <div class="col-md-6<?= $sembunyi ? ' menu-extra d-none' : '' ?>">
                                        <div class="card-soft h-100 menu-card-trigger"
                                            role="button"
                                            tabindex="0"
                                            style="cursor: pointer;"
                                            data-nama="<?= e($m['nama_menu']) ?>"
                                            data-kategori="<?= e($m['nama_kategori'] ?? $kategori) ?>"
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
                                            <div class="card-body py-2">
                                                <div class="d-flex justify-content-between align-items-start gap-2">
                                                    <h6 class="mb-1"><?= e($m['nama_menu']) ?></h6>
                                                    <span class="tag orange text-nowrap"><?= rupiah($m['harga']) ?></span>
                                                </div>
                                                <p class="text-muted small mb-2"><?= e(excerpt($m['deskripsi'], 70)) ?></p>
                                                <div class="d-flex flex-wrap gap-1 small">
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

<div class="modal fade" id="modalDetailMenu" tabindex="-1" aria-labelledby="modalDetailMenuLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <div>
                    <small id="detailMenuKategori" class="text-success fw-semibold d-block"></small>
                    <h5 class="modal-title fw-bold" id="modalDetailMenuLabel">Detail Menu</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4 align-items-center">
                    <div class="col-md-6 text-center bg-light rounded p-3">
                        <img id="detailMenuGambar" src="" alt="" class="img-fluid rounded" style="max-height: 320px; width: auto; object-fit: contain;">
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h4 id="detailMenuNama" class="fw-bold mb-0"></h4>
                            <span id="detailMenuHarga" class="badge bg-warning text-dark fs-6 text-nowrap"></span>
                        </div>

                        <p id="detailMenuDeskripsi" class="text-muted small mb-3" style="white-space: pre-line;"></p>

                        <div class="d-flex flex-wrap gap-2 small">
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

    // ===== Tombol "Lihat semua" / "Tampilkan lebih sedikit" per kategori =====
    document.querySelectorAll('.btn-toggle-menu').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const kategori = this.closest('.menu-kategori');
            if (!kategori) return;

            const btnAtas = kategori.querySelector('.btn-toggle-menu[data-role="atas"]');
            const wrapBawah = kategori.querySelector('.menu-tutup-wrap');
            const terbuka = btnAtas.getAttribute('aria-expanded') === 'true';

            // Tampilkan / sembunyikan menu sisa
            kategori.querySelectorAll('.menu-extra').forEach(function (el) {
                el.classList.toggle('d-none', terbuka);
            });

            // Tombol atas: "Lihat semua" <-> "Sembunyikan"
            btnAtas.setAttribute('aria-expanded', terbuka ? 'false' : 'true');
            btnAtas.querySelector('.toggle-label').textContent = terbuka ? 'Lihat semua' : 'Sembunyikan';
            const icon = btnAtas.querySelector('.toggle-icon');
            icon.classList.toggle('bi-chevron-right', terbuka);
            icon.classList.toggle('bi-chevron-up', !terbuka);

            // Tombol bawah hanya muncul saat daftar terbuka
            if (wrapBawah) wrapBawah.classList.toggle('d-none', terbuka);

            // Saat ditutup, balik ke judul kategori supaya halaman tidak "loncat"
            if (terbuka) {
                kategori.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ===== Modal detail menu =====
    const modalEl = document.getElementById('modalDetailMenu');
    if (!modalEl) return;

    // Isi badge; kalau nilainya kosong, sembunyikan seluruh badge-nya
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

    document.querySelectorAll('.menu-card-trigger').forEach(function (card) {
        card.addEventListener('click', function () {
            isiModalDariTrigger(this);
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