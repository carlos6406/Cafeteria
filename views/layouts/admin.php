<?php
/** @var string $templatePath */
$appName = setting('brand_name', config('app.name'));
$brandLogo = trim(setting('brand_logo', ''));
$colorPrimary = safe_color(setting('color_primary', '#4a2c20'), '#4a2c20');
$colorAccent = safe_color(setting('color_accent', '#b07142'), '#b07142');

$navItems = [
    ['label' => 'Dashboard',                  'url' => '/admin',              'icon' => 'dashboard', 'match' => '/admin', 'exact' => true],
    ['label' => 'Pedidos',                    'url' => '/admin/orders',       'icon' => 'receipt',   'match' => '/admin/orders'],
    ['label' => 'Productos y menú',           'url' => '/admin/products',     'icon' => 'coffee',    'match' => '/admin/products'],
    ['label' => 'Categorías',                 'url' => '/admin/categories',   'icon' => 'layers',    'match' => '/admin/categories'],
    ['label' => 'Clientes',                   'url' => '/admin/customers',    'icon' => 'users',     'match' => '/admin/customers'],
    ['label' => 'Reservas',                   'url' => '/admin/reservations', 'icon' => 'calendar',  'match' => '/admin/reservations'],
    ['label' => 'Promociones',                'url' => '/admin/promotions',   'icon' => 'tag',       'match' => '/admin/promotions'],
    ['label' => 'Banners y contenido visual', 'url' => '/admin/banners',      'icon' => 'image',     'match' => '/admin/banners'],
    ['label' => 'Gestión de horarios',        'url' => '/admin/hours',        'icon' => 'clock',     'match' => '/admin/hours'],
    ['label' => 'Configuración del sitio',    'url' => '/admin/settings',     'icon' => 'settings',  'match' => '/admin/settings'],
];
$current = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/') ?: '/';
$success = flash('success');
$error = flash('error');
$pendingOrdersBadge = 0;
$pendingReservationsBadge = 0;
try {
    $pendingOrdersBadge = (int) \App\Database::connection()->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
    $pendingReservationsBadge = (int) \App\Database::connection()->query("SELECT COUNT(*) FROM reservations WHERE status = 'pending'")->fetchColumn();
} catch (\Throwable) {}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Administración') ?> — <?= e($appName) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
    <style>
        :root {
            --color-primary: <?= e($colorPrimary) ?>;
            --color-accent: <?= e($colorAccent) ?>;
        }
    </style>
</head>
<body class="min-h-screen bg-cream text-ink">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside data-admin-sidebar class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col bg-espresso-950 p-5 text-cream transition-transform lg:static lg:translate-x-0">
        <a href="<?= url('/admin') ?>" class="flex items-center gap-3 px-2 py-2">
            <?php if ($brandLogo !== ''): ?>
                <img src="<?= e(upload_path($brandLogo)) ?>" alt="<?= e($appName) ?>" class="h-10 w-10 rounded-full object-cover border border-white/20">
            <?php else: ?>
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-caramel-500 text-white">
                    <?= icon('coffee', 'h-5 w-5') ?>
                </span>
            <?php endif; ?>
            <div class="min-w-0">
                <p class="truncate font-display text-lg font-semibold leading-tight text-white"><?= e($appName) ?></p>
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-espresso-300">Panel Admin</p>
            </div>
        </a>

        <nav class="mt-6 flex-1 space-y-1 overflow-y-auto pr-1" aria-label="Menú administrativo">
            <?php foreach ($navItems as $item): ?>
                <?php $active = !empty($item['exact']) ? $current === $item['match'] : str_starts_with($current, $item['match']); ?>
                <a href="<?= url($item['url']) ?>" class="admin-link <?= $active ? 'admin-link-active' : '' ?>">
                    <?= icon($item['icon'], 'h-[18px] w-[18px] shrink-0') ?>
                    <span class="flex-1 truncate"><?= e($item['label']) ?></span>
                    <?php if ($item['url'] === '/admin/orders' && $pendingOrdersBadge > 0): ?>
                        <span class="rounded-full bg-amber-400 px-2 py-0.5 text-[10px] font-bold text-espresso-950"><?= $pendingOrdersBadge ?></span>
                    <?php elseif ($item['url'] === '/admin/reservations' && $pendingReservationsBadge > 0): ?>
                        <span class="rounded-full bg-caramel-400 px-2 py-0.5 text-[10px] font-bold text-espresso-950"><?= $pendingReservationsBadge ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="mt-4 space-y-1 border-t border-white/10 pt-4">
            <a href="<?= url('/') ?>" target="_blank" rel="noopener" class="admin-link">
                <?= icon('external', 'h-[18px] w-[18px]') ?><span>Ver sitio público</span>
            </a>
            <form method="post" action="<?= url('/admin/logout') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="admin-link w-full text-left">
                    <?= icon('logout', 'h-[18px] w-[18px]') ?><span>Cerrar sesión</span>
                </button>
            </form>
        </div>
    </aside>

    <div data-admin-overlay class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden"></div>

    <!-- Main -->
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-sand bg-white/90 px-5 backdrop-blur sm:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button type="button" data-admin-toggle class="flex h-10 w-10 items-center justify-center rounded-xl border border-sand text-espresso-800 lg:hidden" aria-label="Menú">
                    <?= icon('menu', 'h-5 w-5') ?>
                </button>
                <h1 class="truncate font-display text-xl font-semibold text-espresso-900 sm:text-2xl"><?= e($pageTitle ?? 'Panel') ?></h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="<?= url('/menu') ?>" target="_blank" class="hidden rounded-full border border-sand bg-cream px-3.5 py-1.5 text-xs font-semibold text-espresso-800 hover:bg-latte sm:inline-flex items-center gap-1.5">
                    <?= icon('coffee', 'h-3.5 w-3.5') ?><span>Ver menú</span>
                </a>
                <span class="hidden text-sm font-medium text-espresso-600 md:inline"><?= e(\App\Auth::user() ?? '') ?></span>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-espresso-800 text-xs font-bold text-cream">
                    <?= e(strtoupper(substr((string) (\App\Auth::user() ?? 'A'), 0, 1))) ?>
                </span>
            </div>
        </header>

        <main class="flex-1 px-5 py-7 sm:px-8">
            <?php if ($success): ?>
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-800">
                    <?= icon('check-circle', 'h-5 w-5 shrink-0') ?><span><?= e($success) ?></span>
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-800">
                    <?= icon('alert', 'h-5 w-5 shrink-0') ?><span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <?php require $templatePath; ?>
        </main>
    </div>
</div>
<script src="<?= asset('assets/js/app.js') ?>"></script>
<script>
    (function () {
        const sidebar = document.querySelector('[data-admin-sidebar]');
        const overlay = document.querySelector('[data-admin-overlay]');
        const toggle = document.querySelector('[data-admin-toggle]');
        if (!sidebar || !toggle) return;
        const close = () => {
            sidebar.classList.add('-translate-x-full');
            overlay?.classList.add('hidden');
        };
        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay?.classList.toggle('hidden');
        });
        overlay?.addEventListener('click', close);
    })();
</script>
</body>
</html>
