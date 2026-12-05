<?php
/**
 * Kelola submenu makanan/minuman 1 tempat.
 * @var array $tempat @var array $menu @var array|null $menuEdit @var array $kategori
 */
$idTempatAktif = (int) $tempat['id_tempat'];
$val = fn(string $k, $default = '') => $menuEdit[$k] ?? ($_POST[$k] ?? $default);
$formAction = $menuEdit
    ? BASE_URL . '/admin/tempat/' . $idTempatAktif . '/menu/' . (int) $menuEdit['id_menu'] . '/edit'
    : BASE_URL . '/admin/tempat/' . $idTempatAktif . '/menu/create';

// Format angka: 12.0 -> "12", 12.5 -> "12.5"
$fmt = fn($v) => rtrim(rtrim(number_format((float) $v, 1), '0'), '.');

// Nilai form: kalau 0 / kosong, tampilkan kosong supaya tidak muncul "0,00"
$valNum = function (string $k) use ($val) {
    $v = $val($k);
    return ($v === '' || $v === null || (float) $v == 0) ? '' : $v;
};

// Nilai kalori di form: kosong/null -> '', angka termasuk 0 -> tampilkan angkanya
$valKalori = function () use ($val, $fmt) {
    $v = $val('kalori');
    if ($v === '' || $v === null) {
        return '';
    }
    return $fmt($v);
};
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="h4 mb-0">Kelola Menu — <?= e($tempat['nama_tempat']) ?></h1>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/admin/tempat/<?= $idTempatAktif ?>/edit" class="btn btn-outline-success btn-sm"><i
                class="bi bi-pencil me-1"></i>Edit Tempat</a>
        <a href="<?= BASE_URL ?>/admin/tempat" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<!-- ====== KATEGORI MENU ====== -->
<div class="panel-white mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h6 class="mb-0"><i class="bi bi-tags me-2 text-success"></i>Kategori Menu</h6>
        <button type="button" class="btn btn-green btn-sm fw-semibold" data-bs-toggle="modal"
            data-bs-target="#modalTambahKategoriMenu">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-end" style="width:110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kategori)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">Belum ada kategori menu.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($kategori as $idx => $k): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-semibold"><?= e($k['nama_kategori']) ?></td>
                            <td class="text-muted small"><?= e($k['deskripsi'] ?? '-') ?></td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-soft-green btn-edit-kategori-menu" title="Edit"
                                    data-id="<?= (int) $k['id_kategori_menu'] ?>" data-nama="<?= e($k['nama_kategori']) ?>"
                                    data-deskripsi="<?= e($k['deskripsi'] ?? '') ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="<?= BASE_URL ?>/admin/tempat/kategori/<?= (int) $k['id_kategori_menu'] ?>/delete"
                                    method="post" class="d-inline"
                                    data-confirm="Hapus kategori '<?= e($k['nama_kategori']) ?>'?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_tempat" value="<?= $idTempatAktif ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="row g-4">
    <!-- ====== DAFTAR MENU ====== -->
    <div class="col-lg-7">
        <div class="panel-white">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0"><i class="bi bi-list-ul me-2 text-success"></i>Daftar Menu (<?= count($menu) ?>)</h6>
            </div>
            <?php $q = $q ?? trim((string) ($_GET['q'] ?? '')); ?>
            <form action="<?= BASE_URL ?>/admin/tempat/<?= $idTempatAktif ?>/menu" method="get" class="mb-3">
                <div class="d-flex gap-2 align-items-center">
                    <input type="text" name="q" class="form-control" value="<?= e($q) ?>"
                        placeholder="Cari nama atau deskripsi menu...">
                    <button type="submit" class="btn btn-green fw-semibold px-4 text-nowrap">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>
                    <?php if ($q !== ''): ?>
                        <a href="<?= BASE_URL ?>/admin/tempat/<?= $idTempatAktif ?>/menu"
                            class="btn btn-outline-secondary text-nowrap">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Menu</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Kalori</th>
                            <th class="text-end">P/K/L (g)</th>
                            <th>Waktu</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$menu): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <?= $q !== '' ? 'Tidak ada menu yang cocok dengan "' . e($q) . '".' : 'Belum ada menu.' ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($menu as $m): ?>
                            <?php
                            $pkl = [];
                            if ((float) ($m['protein'] ?? 0) > 0)
                                $pkl[] = 'P ' . $fmt($m['protein']);
                            if ((float) ($m['karbohidrat'] ?? 0) > 0)
                                $pkl[] = 'K ' . $fmt($m['karbohidrat']);
                            if ((float) ($m['lemak'] ?? 0) > 0)
                                $pkl[] = 'L ' . $fmt($m['lemak']);
                            ?>
                            <tr>
                                <td>
                                    <img src="<?= img_url($m['foto_menu'], 'menu') ?>" alt=""
                                        style="width:58px;height:42px;object-fit:cover;border-radius:6px;">
                                </td>
                                <td>
                                    <span class="fw-semibold"><?= e($m['nama_menu']) ?></span><br>
                                    <small class="text-muted"><?= e(excerpt($m['deskripsi'], 45)) ?></small>
                                </td>
                                <td class="text-end text-nowrap"><?= rupiah($m['harga']) ?></td>
                                <td class="text-end text-nowrap">
                                    <?= (isset($m['kalori']) && $m['kalori'] !== '' && $m['kalori'] !== null) ? $fmt($m['kalori']) . ' kkal' : '-' ?>
                                </td>
                                <td class="text-end small text-nowrap">
                                    <?= $pkl ? implode(' / ', $pkl) : '-' ?>
                                </td>
                                <td class="small text-nowrap">
                                    <?= (int) ($m['estimasi_waktu'] ?? 0) > 0 ? (int) $m['estimasi_waktu'] . ' mnt' : '-' ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="<?= BASE_URL ?>/admin/tempat/<?= $idTempatAktif ?>/menu?edit=<?= (int) $m['id_menu'] ?>"
                                        class="btn btn-sm btn-soft-green" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form
                                        action="<?= BASE_URL ?>/admin/tempat/<?= $idTempatAktif ?>/menu/<?= (int) $m['id_menu'] ?>/delete"
                                        method="post" class="d-inline"
                                        data-confirm="Hapus menu '<?= e($m['nama_menu']) ?>'?">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id_tempat" value="<?= $idTempatAktif ?>">
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ====== FORM MENU ====== -->
    <div class="col-lg-5">
        <div class="panel-white">
            <h6 class="mb-3">
                <i class="bi <?= $menuEdit ? 'bi-pencil-square' : 'bi-plus-circle' ?> me-2 text-success"></i>
                <?= $menuEdit ? 'Edit Menu: ' . e($menuEdit['nama_menu']) : 'Tambah Menu Baru' ?>
            </h6>

            <form action="<?= $formAction ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="id_tempat" value="<?= $idTempatAktif ?>">

                <div class="mb-3">
                    <label for="nama_menu" class="form-label small fw-semibold">Nama Menu</label>
                    <input type="text" class="form-control" id="nama_menu" name="nama_menu" minlength="2" required
                        value="<?= e($val('nama_menu')) ?>" placeholder="mis. Jus Alpukat Madu">
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label small fw-semibold">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="2"
                        placeholder="Deskripsi singkat menu…"><?= e($val('deskripsi')) ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="id_kategori_menu" class="form-label small fw-semibold">Kategori Menu</label>
                    <select class="form-select" id="id_kategori_menu" name="id_kategori_menu">
                        <option value="">— Tanpa Kategori —</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= (int) $k['id_kategori_menu'] ?>" <?= (int) ($val('id_kategori_menu', 0)) === (int) $k['id_kategori_menu'] ? 'selected' : '' ?>>
                                <?= e($k['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">Pilih kategori atau tambah kategori baru langsung dari sini.</div>
                    <button type="button" class="btn btn-sm btn-soft-green mt-2" data-bs-toggle="modal"
                        data-bs-target="#modalTambahKategoriMenu">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Kategori Baru
                    </button>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_best_seller" name="is_best_seller"
                            value="1" <?= !empty($val('is_best_seller', 0)) ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-semibold" for="is_best_seller">
                            Tandai sebagai Menu Best Seller
                        </label>
                    </div>
                    <div class="form-text">Akan ditampilkan di bagian Menu Best Seller sesuai kategorinya.</div>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_post_workout" name="is_post_workout"
                            value="1" <?= !empty($val('is_post_workout', 0)) ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-semibold" for="is_post_workout">
                            Tandai sebagai Menu Post Workout
                        </label>
                    </div>
                    <div class="form-text">Akan ditampilkan di bagian Menu Light Post Workout sesuai kategorinya.</div>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_pre_workout" name="is_pre_workout"
                            value="1" <?= !empty($val('is_pre_workout', 0)) ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-semibold" for="is_pre_workout">
                            Tandai sebagai Menu Pre-Workout
                        </label>
                    </div>
                    <div class="form-text">Akan ditampilkan di bagian Menu Pre-Workout sesuai kategorinya.</div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="harga" class="form-label small fw-semibold">Harga (Rp)</label>
                        <input type="number" min="0" class="form-control" id="harga" name="harga" required
                            value="<?= e($val('harga')) ?>" placeholder="25000">
                    </div>
                    <div class="col-6">
                        <label for="kalori" class="form-label small fw-semibold">Kalori (kkal)</label>
                        <input type="number" step="0.1" min="0" class="form-control" id="kalori" name="kalori"
                            value="<?= e($valKalori()) ?>" placeholder="Kosongkan atau isi 0">
                    </div>
                    <div class="col-12">
                        <label for="estimasi_waktu" class="form-label small fw-semibold">Estimasi Waktu (mnt)</label>
                        <input type="number" min="0" class="form-control" id="estimasi_waktu" name="estimasi_waktu"
                            value="<?= e($valNum('estimasi_waktu')) ?>" placeholder="Boleh kosong">
                    </div>
                    <div class="col-4">
                        <label for="protein" class="form-label small fw-semibold">Protein (g)</label>
                        <input type="number" step="0.1" min="0" class="form-control" id="protein" name="protein"
                            value="<?= e($valNum('protein')) ?>" placeholder="Boleh kosong">
                    </div>
                    <div class="col-4">
                        <label for="karbohidrat" class="form-label small fw-semibold">Karbo (g)</label>
                        <input type="number" step="0.1" min="0" class="form-control" id="karbohidrat" name="karbohidrat"
                            value="<?= e($valNum('karbohidrat')) ?>" placeholder="Boleh kosong">
                    </div>
                    <div class="col-4">
                        <label for="lemak" class="form-label small fw-semibold">Lemak (g)</label>
                        <input type="number" step="0.1" min="0" class="form-control" id="lemak" name="lemak"
                            value="<?= e($valNum('lemak')) ?>" placeholder="Boleh kosong">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="foto_menu" class="form-label small fw-semibold">Foto Menu</label>
                    <?php $adaFotoMenu = $menuEdit && !empty($menuEdit['foto_menu']); ?>
                    <?php if ($adaFotoMenu): ?>
                        <div class="position-relative mb-2">
                            <img src="<?= img_url($menuEdit['foto_menu'], 'menu') ?>" alt="Foto menu" id="previewFotoMenu"
                                class="img-fluid rounded-3" style="width:100%;height:150px;object-fit:cover;">
                            <span class="badge text-bg-light border position-absolute top-0 end-0 m-2"
                                style="font-size:.68rem;">
                                <i class="bi bi-image me-1"></i>Foto saat ini
                            </span>
                        </div>
                    <?php else: ?>
                        <div class="position-relative mb-2">
                            <img src="<?= BASE_URL ?>/assets/img/placeholder.svg" alt="Preview foto menu"
                                id="previewFotoMenu" class="img-fluid rounded-3"
                                style="width:100%;height:150px;object-fit:cover;">
                        </div>
                    <?php endif; ?>

                    <input type="file" class="form-control" id="foto_menu" name="foto_menu"
                        accept="image/jpeg,image/png,image/webp" data-preview="#previewFotoMenu"
                        data-preview-placeholder="<?= BASE_URL ?>/assets/img/placeholder.svg">
                    <div class="form-text">
                        <?= $adaFotoMenu
                            ? 'Pilih file baru untuk mengganti foto lama.'
                            : 'Belum ada foto. Pilih JPG, PNG, atau WEBP (maks. 2 MB).' ?>
                    </div>

                    <?php if ($adaFotoMenu): ?>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" value="1" id="hapus_foto_menu"
                                name="hapus_foto_menu">
                            <label class="form-check-label small text-danger" for="hapus_foto_menu">
                                <i class="bi bi-trash me-1"></i>Hapus foto saat ini
                            </label>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-green fw-semibold flex-fill">
                        <i class="bi bi-save me-1"></i><?= $menuEdit ? 'Simpan' : 'Tambah Menu' ?>
                    </button>
                    <?php if ($menuEdit): ?>
                        <a href="<?= BASE_URL ?>/admin/tempat/<?= $idTempatAktif ?>/menu"
                            class="btn btn-outline-secondary">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== Modal Tambah Kategori Menu ===== -->
<div class="modal fade" id="modalTambahKategoriMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah Kategori Menu</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="<?= BASE_URL ?>/admin/tempat/kategori/store" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id_tempat" value="<?= $idTempatAktif ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_kategori_menu_baru" class="form-label small fw-semibold">Nama Kategori</label>
                        <input type="text" class="form-control" id="nama_kategori_menu_baru" name="nama_kategori"
                            minlength="2" required placeholder="mis. Dessert Sehat">
                    </div>
                    <div class="mb-0">
                        <label for="deskripsi_kategori_menu_baru" class="form-label small fw-semibold">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi_kategori_menu_baru" name="deskripsi" rows="2"
                            placeholder="Deskripsi singkat kategori…"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-green btn-sm fw-semibold">
                        <i class="bi bi-save me-1"></i>Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== Modal Edit Kategori Menu ===== -->
<div class="modal fade" id="modalEditKategoriMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Kategori Menu</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formEditKategoriMenu" action="" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id_tempat" value="<?= $idTempatAktif ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nama_kategori_menu" class="form-label small fw-semibold">Nama Kategori</label>
                        <input type="text" class="form-control" id="edit_nama_kategori_menu" name="nama_kategori"
                            minlength="2" required>
                    </div>
                    <div class="mb-0">
                        <label for="edit_deskripsi_kategori_menu" class="form-label small fw-semibold">Deskripsi</label>
                        <textarea class="form-control" id="edit_deskripsi_kategori_menu" name="deskripsi"
                            rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-green btn-sm fw-semibold">
                        <i class="bi bi-save me-1"></i>Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEditEl = document.getElementById('modalEditKategoriMenu');
        const formEditEl = document.getElementById('formEditKategoriMenu');
        const inputNamaEl = document.getElementById('edit_nama_kategori_menu');
        const inputDeskEl = document.getElementById('edit_deskripsi_kategori_menu');

        document.querySelectorAll('.btn-edit-kategori-menu').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                formEditEl.action = "<?= BASE_URL ?>/admin/tempat/kategori/" + id + "/update";
                inputNamaEl.value = this.getAttribute('data-nama') || '';
                inputDeskEl.value = this.getAttribute('data-deskripsi') || '';

                if (window.bootstrap && typeof window.bootstrap.Modal === 'function') {
                    window.bootstrap.Modal.getOrCreateInstance(modalEditEl).show();
                }
            });
        });
    });
</script>