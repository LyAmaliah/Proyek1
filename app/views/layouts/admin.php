<?php
/**
 * Layout dashboard admin (sidebar hijau kiri + topbar).
 * @var string $content
 */
Auth::requireAdmin();
$aktif = $activeNav ?? '';
$menu = [
    'dashboard' => ['label' => 'Dashboard',     'icon' => 'bi-speedometer2',        'url' => '/admin'],
    'artikel'   => ['label' => 'Artikel',       'icon' => 'bi-newspaper',           'url' => '/admin/artikel'],
    'gizi'      => ['label' => 'Gizi & Kalori', 'icon' => 'bi-egg-fried',           'url' => '/admin/gizi'],
    'resep'     => ['label' => 'Resep',         'icon' => 'bi-journal-richtext',    'url' => '/admin/resep'],
    'tempat'    => ['label' => 'Tempat & Menu', 'icon' => 'bi-shop',                'url' => '/admin/tempat'],
    'tips'      => ['label' => 'Tips Harian',   'icon' => 'bi-lightbulb',           'url' => '/admin/tips'],
    'pengguna'  => ['label' => 'Pengguna',      'icon' => 'bi-people',              'url' => '/admin/pengguna'],
    'ulasan'    => ['label' => 'Ulasan',        'icon' => 'bi-chat-left-text',      'url' => '/admin/ulasan'],
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' · ' : '' ?>Admin <?= e(APP_NAME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css?v=<?= APP_VERSION ?>" rel="stylesheet">
</head>
<body class="admin-body">

<div class="d-flex min-vh-100" id="wrapper">

    <!-- ======================= SIDEBAR HIJAU KIRI ======================= -->
    <aside class="admin-sidebar" id="sidebarMenu">
        <div class="admin-sidebar-inner">
            <div class="sidebar-brand px-3 py-2 d-flex align-items-center gap-2">
                <img src="<?= BASE_URL ?>/uploads/logo/logo_healthyhabit.png" alt="Logo HealthyHabit" width="34" height="34" class="d-inline-block align-text-top flex-shrink-0">
                <span class="fw-bold text-white text-truncate">Healthy<span class="text-accent">Habit</span></span>
                <button type="button" class="btn btn-sm text-white ms-auto px-2 py-1" id="closeSidebar"
                        aria-label="Tutup sidebar" title="Tutup sidebar" style="background: rgba(255,255,255,0.12); border-radius: 6px; position: relative; z-index: 1065;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="sidebar-user px-3 py-2 mb-1 mx-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge fs-5 flex-shrink-0"></i>
                    <div class="lh-sm text-truncate">
                        <small class="d-block text-white-50">Masuk sebagai</small>
                        <small class="fw-semibold text-white"><?= e(Auth::user()['username'] ?? 'Admin') ?></small>
                    </div>
                </div>
            </div>

            <ul class="nav flex-column sidebar-nav flex-grow-1">
                <?php foreach ($menu as $key => $item): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $aktif === $key ? 'active' : '' ?>"
                           href="<?= BASE_URL . $item['url'] ?>">
                            <i class="bi <?= $item['icon'] ?> me-2"></i><span><?= $item['label'] ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
                <li class="nav-item mt-auto pt-2 pb-3 border-top border-white border-opacity-10">
                    <a class="nav-link text-danger-soft" href="<?= BASE_URL ?>/auth/logout">
                        <i class="bi bi-box-arrow-right me-2"></i><span>Keluar</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <!-- Backdrop mobile -->
    <div id="sidebarBackdrop"
         style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:1040;"></div>

    <!-- ======================= KONTEN ======================= -->
    <div class="admin-main flex-grow-1">
        <nav class="admin-topbar navbar navbar-expand navbar-light bg-white border-bottom px-3 py-2">
            <button type="button" class="btn btn-outline-success btn-sm me-2" id="openSidebar"
                    aria-label="Buka atau tutup sidebar" title="Buka / Tutup Sidebar" style="position: relative; z-index: 1055;">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="navbar-text fw-semibold text-truncate">
                <?= isset($pageTitle) ? e($pageTitle) : 'Dashboard' ?>
            </span>
            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="badge text-bg-success"><i class="bi bi-shield-check me-1"></i>Admin</span>
            </div>
        </nav>

        <main class="admin-content p-3 p-lg-4">
            <?php $flashList = get_flash(); ?>
            <?php foreach ($flashList ?? [] as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-info-circle me-1"></i><?= $f['message'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endforeach; ?>

            <?= $content ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js?v=<?= APP_VERSION ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('wrapper');
    const sidebar = document.getElementById('sidebarMenu');
    const openBtn = document.getElementById('openSidebar');
    const closeBtn = document.getElementById('closeSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (!wrapper || !sidebar) return;

    function syncBackdrop() {
        if (!backdrop) return;
        const isMobile = window.innerWidth < 768;
        const isOpen = !sidebar.classList.contains('is-closed');
        backdrop.style.display = (isMobile && isOpen) ? 'block' : 'none';
    }

    function setTertutup(tertutup) {
        sidebar.classList.toggle('is-closed', tertutup);
        wrapper.classList.toggle('sidebar-hidden', tertutup);
        syncBackdrop();
    }

    setTertutup(window.innerWidth < 768);

    function handleToggle(e, targetState) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        const nextState = typeof targetState === 'boolean'
            ? targetState
            : !sidebar.classList.contains('is-closed');
        setTertutup(nextState);
    }

    if (openBtn) {
        openBtn.addEventListener('click', function (e) { handleToggle(e); });
        openBtn.addEventListener('touchend', function (e) { handleToggle(e); }, { passive: false });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function (e) { handleToggle(e, true); });
        closeBtn.addEventListener('touchend', function (e) { handleToggle(e, true); }, { passive: false });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function (e) { handleToggle(e, true); });
        backdrop.addEventListener('touchend', function (e) { handleToggle(e, true); }, { passive: false });
    }

    window.addEventListener('resize', syncBackdrop);
});
</script>
</body>
</html>