<?php
/** @var array $stats */
/** @var array $topProducts */
/** @var array $recentOrders */
/** @var array $upcomingReservations */
/** @var array $lowStockProducts */

$kpis = [
    ['label' => 'Ingresos del día',  'value' => money($stats['revenue_today'], true), 'sub' => $stats['sales_today'] . ' venta(s) hoy', 'icon' => 'dollar', 'url' => '/admin/orders'],
    ['label' => 'Ingresos del mes',  'value' => money($stats['revenue_month'], true), 'sub' => 'Acumulado ' . date('m/Y'),            'icon' => 'trending', 'url' => '/admin/orders'],
    ['label' => 'Pedidos pendientes','value' => (string) $stats['orders_pending'],    'sub' => $stats['orders_completed'] . ' completados / ' . $stats['orders_total'] . ' total', 'icon' => 'receipt', 'url' => '/admin/orders?status=pending'],
    ['label' => 'Reservas próximas', 'value' => (string) $stats['upcoming_reservations'], 'sub' => $stats['customers'] . ' clientes registrados', 'icon' => 'calendar', 'url' => '/admin/reservations'],
];
?>
<!-- KPIs reales desde SQLite -->
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <?php foreach ($kpis as $kpi): ?>
        <a href="<?= url($kpi['url']) ?>" class="admin-card flex items-start gap-4 p-5 transition hover:-translate-y-0.5 hover:border-caramel-300 hover:shadow-md">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-latte text-caramel-700">
                <?= icon($kpi['icon'], 'h-6 w-6') ?>
            </span>
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wider text-espresso-500"><?= e($kpi['label']) ?></p>
                <p class="mt-1 font-display text-2xl font-bold text-espresso-950 truncate"><?= e($kpi['value']) ?></p>
                <p class="mt-0.5 text-xs text-espresso-500"><?= e($kpi['sub']) ?></p>
            </div>
        </a>
    <?php endforeach; ?>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <!-- Pedidos recientes -->
    <div class="admin-card p-6">
        <div class="flex items-center justify-between gap-2">
            <h2 class="font-display text-lg font-semibold text-espresso-950">Pedidos recientes</h2>
            <a href="<?= url('/admin/orders') ?>" class="text-xs font-semibold text-caramel-700 hover:underline">Ver todos</a>
        </div>
        <?php if (empty($recentOrders)): ?>
            <p class="mt-5 rounded-xl border border-dashed border-sand bg-cream p-6 text-center text-xs text-espresso-500">
                Aún no hay pedidos registrados. Los pedidos realizados desde el sitio aparecerán aquí.
            </p>
        <?php else: ?>
            <ul class="mt-4 divide-y divide-sand text-sm">
                <?php foreach ($recentOrders as $o): ?>
                    <li class="flex items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <a href="<?= url('/admin/orders/' . (int) $o['id']) ?>" class="font-semibold text-espresso-950 hover:text-caramel-700"><?= e($o['code']) ?></a>
                            <p class="truncate text-xs text-espresso-500"><?= e($o['customer_name']) ?> · <?= e(format_date_es((string) $o['created_at'])) ?></p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="rounded-full border px-2.5 py-0.5 text-[10px] font-semibold <?= order_status_badge((string) $o['status']) ?>">
                                <?= e(order_status_label((string) $o['status'])) ?>
                            </span>
                            <span class="font-semibold text-espresso-950"><?= e(money((float) $o['total'], true)) ?></span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <!-- Productos más vendidos -->
    <div class="admin-card p-6">
        <div class="flex items-center justify-between gap-2">
            <h2 class="font-display text-lg font-semibold text-espresso-950">Productos más vendidos</h2>
            <a href="<?= url('/admin/products') ?>" class="text-xs font-semibold text-caramel-700 hover:underline">Gestionar menú</a>
        </div>
        <?php if (empty($topProducts)): ?>
            <p class="mt-5 rounded-xl border border-dashed border-sand bg-cream p-6 text-center text-xs text-espresso-500">
                Sin ventas registradas todavía. Aquí se mostrarán los productos con mayor demanda.
            </p>
        <?php else: ?>
            <ul class="mt-4 divide-y divide-sand text-sm">
                <?php foreach ($topProducts as $tp): ?>
                    <li class="flex items-center justify-between gap-3 py-3">
                        <span class="font-medium text-espresso-900 truncate"><?= e($tp['product_name']) ?></span>
                        <span class="shrink-0 text-xs text-espresso-600">
                            <strong class="text-espresso-950"><?= (int) $tp['total_qty'] ?></strong> unid. · <?= e(money((float) $tp['total_revenue'], true)) ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <!-- Reservas próximas -->
    <div class="admin-card p-6">
        <div class="flex items-center justify-between gap-2">
            <h2 class="font-display text-lg font-semibold text-espresso-950">Reservas próximas</h2>
            <a href="<?= url('/admin/reservations') ?>" class="text-xs font-semibold text-caramel-700 hover:underline">Ver todas</a>
        </div>
        <?php if (empty($upcomingReservations)): ?>
            <p class="mt-5 rounded-xl border border-dashed border-sand bg-cream p-6 text-center text-xs text-espresso-500">
                No hay reservas pendientes o confirmadas próximas.
            </p>
        <?php else: ?>
            <ul class="mt-4 divide-y divide-sand text-sm">
                <?php foreach ($upcomingReservations as $r): ?>
                    <li class="flex items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <p class="font-semibold text-espresso-950 truncate"><?= e($r['customer_name']) ?></p>
                            <p class="text-xs text-espresso-500"><?= e(format_date_es((string) $r['reservation_date'], false)) ?> · <?= e($r['reservation_time']) ?> · <?= (int) $r['guests'] ?> pers.</p>
                        </div>
                        <span class="shrink-0 rounded-full border px-2.5 py-0.5 text-[10px] font-semibold <?= reservation_status_badge((string) $r['status']) ?>">
                            <?= e(reservation_status_label((string) $r['status'])) ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <!-- Poco stock -->
    <div class="admin-card p-6">
        <div class="flex items-center justify-between gap-2">
            <h2 class="font-display text-lg font-semibold text-espresso-950">Productos con poco stock</h2>
            <a href="<?= url('/admin/products') ?>" class="text-xs font-semibold text-caramel-700 hover:underline">Actualizar stock</a>
        </div>
        <?php if (empty($lowStockProducts)): ?>
            <p class="mt-5 rounded-xl border border-dashed border-sand bg-cream p-6 text-center text-xs text-espresso-500">
                Todo el inventario controlado tiene stock suficiente.
            </p>
        <?php else: ?>
            <ul class="mt-4 divide-y divide-sand text-sm">
                <?php foreach ($lowStockProducts as $ls): ?>
                    <li class="flex items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <a href="<?= url('/admin/products/' . (int) $ls['id'] . '/edit') ?>" class="font-semibold text-espresso-950 hover:text-caramel-700 truncate block"><?= e($ls['name']) ?></a>
                            <p class="text-xs text-espresso-500"><?= e($ls['category_name'] ?? 'Sin categoría') ?></p>
                        </div>
                        <span class="shrink-0 rounded-full border px-3 py-0.5 text-xs font-bold <?= (int) $ls['stock_qty'] <= 0 ? 'border-red-200 bg-red-50 text-red-700' : 'border-amber-200 bg-amber-50 text-amber-800' ?>">
                            <?= (int) $ls['stock_qty'] ?> unid.
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<!-- Accesos rápidos -->
<div class="mt-6 rounded-3xl bg-espresso-950 p-7 text-cream">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="font-display text-lg font-semibold text-white">Resumen del catálogo y accesos rápidos</h2>
            <p class="mt-0.5 text-xs text-espresso-300"><?= $stats['categories'] ?> categorías activas · <?= $stats['products'] ?> productos activos en el menú</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="<?= url('/admin/products/create') ?>" class="btn-light py-2 text-xs"><?= icon('plus', 'h-4 w-4') ?> Nuevo producto</a>
            <a href="<?= url('/admin/categories/create') ?>" class="btn-ghost-light py-2 text-xs"><?= icon('layers', 'h-4 w-4') ?> Nueva categoría</a>
            <a href="<?= url('/admin/promotions/create') ?>" class="btn-ghost-light py-2 text-xs"><?= icon('tag', 'h-4 w-4') ?> Nueva promoción</a>
            <a href="<?= url('/admin/settings') ?>" class="btn-ghost-light py-2 text-xs"><?= icon('settings', 'h-4 w-4') ?> Configuración</a>
        </div>
    </div>
</div>
