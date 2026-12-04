<?php
/**
- Kelola Tempat & Menu Sehat — FR-05.
- @var array $tempat @var string $q
 */
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="h4 mb-1">Kelola Tempat Sehat</h1>
    </div>
    <a href="<?= BASE_URL ?>/admin/tempat/create" class="btn btn-green fw-semibold">
        <i class="bi bi-plus-lg me-1"></i>Tambah Tempat
    </a>
</div>

<!-- ===== Pencarian tempat ===== -->
<div class="panel-white mb-4">
    <form action="<?= BASE_URL ?>/admin/tempat" method="get" class="row g-2">
        <div class="col-md-8">
            <input type="search" class="form-control" name="q" placeholder="Cari nama/alamat tempat…"
                value="<?= e($q) ?>">
        </div>
        <div class="col-md-4 d-grid">
            <button class="btn btn-soft-green fw-semibold"><i class="bi bi-search me-1"></i>Cari</button>
        </div>
    </form>
</div>

<!-- ===== Daftar tempat ===== -->
<div class="row g-4">
    <?php if (!$tempat): ?>
        <div class="col-12">
            <div class="alert alert-info border-0 text-center mb-0">
                <i class="bi bi-shop fs-3 d-block mb-1"></i>Belum ada tempat terdaftar.
            </div>
        </div>
    <?php endif; ?>

    <?php foreach ($tempat as $t): ?>
        <div class="col-md-6 col-xl-4">
            <div class="card-soft h-100">
                <div class="ratio ratio-16x9">
                    <img src="<?= img_url($t['foto_tempat'], 'tempat') ?>" alt="" class="img-cover">
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="mb-0"><?= e($t['nama_tempat']) ?></h6>
                        <span class="tag orange"><?= (int) $t['jumlah_ulasan'] ?> ulasan</span>
                    </div>
                    <p class="small text-muted mb-1">
                        <i class="bi bi-geo-alt me-1"></i><?= e(excerpt($t['alamat'], 55)) ?>
                    </p>
                    <p class="small text-muted flex-grow-1"><?= e(excerpt($t['deskripsi'], 65)) ?></p>

                    <?php if ($t['link_maps']): ?>
                        <a href="<?= e($t['link_maps']) ?>" target="_blank" rel="noopener" class="small text-success mb-2"><i
                                class="bi bi-map me-1"></i>Buka Google Maps</a>
                    <?php endif; ?>

                    <div class="mt-auto pt-3 border-top">
                        <!-- Tombol Menu Membentang Penuh ke Samping -->
                        <a href="<?= BASE_URL ?>/admin/tempat/<?= (int) $t['id_tempat'] ?>/menu"
                            class="btn btn-sm btn-green w-100 mb-2 py-2 fw-semibold">
                            <i class="bi bi-bookmark-check me-1"></i>Kelola Menu
                            (<?= count(Menu::byTempat((int) $t['id_tempat'])) ?>)
                        </a>

                        <!-- Baris Bawah: Tombol Aksi (Lihat, Edit, Hapus) Rata & Sejajar -->
                        <div class="row g-2 align-items-center">
                            <!-- 1. LIHAT -->
                            <div class="col-4">
                                <a href="<?= BASE_URL ?>/tempat/<?= (int) $t['id_tempat'] ?>" target="_blank"
                                    class="btn btn-sm btn-outline-secondary w-100 d-flex align-items-center justify-content-center py-1 text-nowrap"
                                    style="height: 34px; box-shadow: none;" title="Lihat di Web">
                                    <i class="bi bi-eye me-1"></i>Lihat
                                </a>
                            </div>

                            <!-- 2. EDIT -->
                            <div class="col-4">
                                <a href="<?= BASE_URL ?>/admin/tempat/<?= (int) $t['id_tempat'] ?>/edit"
                                    class="btn btn-sm btn-soft-green w-100 d-flex align-items-center justify-content-center py-1 text-nowrap"
                                    style="height: 34px; box-shadow: none;" title="Edit Tempat">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                            </div>

                            <!-- 3. HAPUS -->
                            <div class="col-4">
                                <form action="<?= BASE_URL ?>/admin/tempat/<?= (int) $t['id_tempat'] ?>/delete"
                                    method="post" class="m-0 p-0 w-100"
                                    data-confirm="Hapus tempat '<?= e($t['nama_tempat']) ?>' beserta seluruh menunya?">
                                    <?= csrf_field() ?>
                                    <button type="submit"
                                        class="btn btn-sm btn-outline-danger w-100 d-flex align-items-center justify-content-center py-1 text-nowrap"
                                        style="height: 34px; box-shadow: none;" title="Hapus Tempat">
                                        <i class="bi bi-trash me-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </div> <!-- /row g-2 -->
                    </div> <!-- /mt-auto -->
                </div> <!-- /card-body -->
            </div> <!-- /card-soft -->
        </div> <!-- /col-md-6 col-xl-4 -->
    <?php endforeach; ?>
</div> <!-- /row g-4 -->