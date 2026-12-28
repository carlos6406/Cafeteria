<?php
$appName = setting('brand_name', config('app.name'));
$tagline = setting('site_tagline', 'Café de especialidad');
$brandLogo = trim(setting('brand_logo', ''));
$isAdmin = \App\Auth::check();
?>
<header class="sticky top-0 z-40 border-b border-sand/80 bg-cream/95 backdrop-blur-md">
    <div class="container-x flex h-20 items-center justify-between gap-4">
        <a href="<?= url('/') ?>" class="group flex items-center gap-3 min-w-0">
            <?php if ($brandLogo !== ''): ?>
                <img src="<?= e(upload_path($brandLogo)) ?>" alt="<?= e($appName) ?>" class="h-11 w-11 rounded-full border border-sand object-cover">
            <?php else: ?>
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primary text-white shadow-soft transition group-hover:scale-105">
                    <?= icon('coffee', 'h-5 w-5') ?>
                </span>
            <?php endif; ?>
            <span class="flex min-w-0 flex-col leading-tight">
                <span class="truncate font-display text-xl font-bold text-espresso-950"><?= e($appName) ?></span>
                <span class="hidden truncate text-[10px] font-bold uppercase tracking-[0.18em] text-caramel-600 sm:block"><?= e($tagline) ?></span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Principal">
            <a href="<?= url('/') ?>" class="nav-link <?= is_active('/') ? 'nav-link-active' : '' ?>">Inicio</a>
            <a href="<?= url('/menu') ?>" class="nav-link <?= is_active('/menu') ? 'nav-link-active' : '' ?>">Menú</a>
            <a href="<?= url('/promociones') ?>" class="nav-link <?= is_active('/promociones') ? 'nav-link-active' : '' ?>">Promociones</a>
            <a href="<?= url('/nosotros') ?>" class="nav-link <?= is_active('/nosotros') ? 'nav-link-active' : '' ?>">Nosotros</a>
            <a href="<?= url('/reservas') ?>" class="nav-link <?= is_active('/reservas') ? 'nav-link-active' : '' ?>">Reservas</a>
            <a href="<?= url('/contacto') ?>" class="nav-link <?= is_active('/contacto') ? 'nav-link-active' : '' ?>">Contacto</a>
        </nav>

        <div class="hidden items-center gap-2.5 lg:flex">
            <button type="button" data-cart-open aria-label="Abrir carrito" class="relative inline-flex h-10 items-center gap-2 rounded-full border border-sand bg-white px-4 text-xs font-semibold text-espresso-900 transition hover:border-caramel-400 hover:bg-latte">
                <?= icon('bag', 'h-4 w-4 text-caramel-600') ?>
                <span>Carrito</span>
                <span data-cart-count class="hidden inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-caramel-600 px-1.5 text-[10px] font-bold text-white">0</span>
            </button>
            <a href="<?= url('/checkout') ?>" class="btn-primary py-2.5 text-xs">
                Realizar pedido
            </a>
            <a href="<?= url($isAdmin ? '/admin' : '/admin/login') ?>" title="<?= $isAdmin ? 'Panel administrativo' : 'Acceso administrador' ?>" aria-label="<?= $isAdmin ? 'Panel administrativo' : 'Acceso administrador' ?>" class="flex h-9 w-9 items-center justify-center rounded-full border border-sand text-espresso-600 transition hover:border-espresso-700 hover:text-espresso-950">
                <?= icon('user', 'h-4 w-4') ?>
            </a>
        </div>

        <div class="flex items-center gap-2 lg:hidden">
            <button type="button" data-cart-open aria-label="Carrito" class="relative flex h-11 w-11 items-center justify-center rounded-full border border-sand bg-white text-espresso-900">
                <?= icon('bag', 'h-5 w-5 text-caramel-600') ?>
                <span data-cart-count class="hidden absolute -right-1 -top-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-caramel-600 px-1 text-[10px] font-bold text-white">0</span>
            </button>
            <button type="button" data-menu-toggle aria-label="Abrir menú" aria-expanded="false" class="flex h-11 w-11 items-center justify-center rounded-full border border-sand bg-white text-espresso-900">
                <span data-menu-open><?= icon('menu', 'h-5 w-5') ?></span>
                <span data-menu-close class="hidden"><?= icon('close', 'h-5 w-5') ?></span>
            </button>
        </div>
    </div>

    <div data-menu-panel class="hidden border-t border-sand bg-cream lg:hidden">
        <nav class="container-x flex flex-col gap-1 py-4" aria-label="Menú móvil">
            <a href="<?= url('/') ?>" class="rounded-xl px-4 py-3 text-sm font-medium <?= is_active('/') ? 'bg-latte font-semibold text-espresso-950' : 'text-espresso-800' ?>">Inicio</a>
            <a href="<?= url('/menu') ?>" class="rounded-xl px-4 py-3 text-sm font-medium <?= is_active('/menu') ? 'bg-latte font-semibold text-espresso-950' : 'text-espresso-800' ?>">Menú</a>
            <a href="<?= url('/promociones') ?>" class="rounded-xl px-4 py-3 text-sm font-medium <?= is_active('/promociones') ? 'bg-latte font-semibold text-espresso-950' : 'text-espresso-800' ?>">Promociones</a>
            <a href="<?= url('/nosotros') ?>" class="rounded-xl px-4 py-3 text-sm font-medium <?= is_active('/nosotros') ? 'bg-latte font-semibold text-espresso-950' : 'text-espresso-800' ?>">Nosotros</a>
            <a href="<?= url('/reservas') ?>" class="rounded-xl px-4 py-3 text-sm font-medium <?= is_active('/reservas') ? 'bg-latte font-semibold text-espresso-950' : 'text-espresso-800' ?>">Reservas</a>
            <a href="<?= url('/contacto') ?>" class="rounded-xl px-4 py-3 text-sm font-medium <?= is_active('/contacto') ? 'bg-latte font-semibold text-espresso-950' : 'text-espresso-800' ?>">Contacto</a>
            <a href="<?= url('/checkout') ?>" class="btn-primary mt-2">Realizar pedido</a>
            <a href="<?= url($isAdmin ? '/admin' : '/admin/login') ?>" class="mt-1 inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2 text-xs font-medium text-espresso-600">
                <?= icon('user', 'h-3.5 w-3.5') ?><span><?= $isAdmin ? 'Panel administrativo' : 'Acceso administrador' ?></span>
            </a>
        </nav>
    </div>
</header>
