<?php
/** @var array $orders */
/** @var string $status */
/** @var string $search */
/** @var array $counts */
/** @var int $totalOrders */
?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap gap-2">
        <a href="<?= url('/admin/orders') ?>" class="rounded-full border px-3.5 py-1.5 text-xs font-semibold <?= $status === '' ? 'border-primary bg-primary text-white' : 'border-sand bg-white text-espresso-800 hover:bg-latte' ?>">
            Todos (<?= $totalOrders ?>)
        </a>
        <?php foreach (order_statuses() as $key => $label): ?>
            <a href="<?= url('/admin/orders?status=' . $key) ?>" class="rounded-full border px-3.5 py-1.5 text-xs font-semibold <?= $status === $key ? 'border-primary bg-primary text-white' : 'border-sand bg-white text-espresso-800 hover:bg-latte' ?>">
                <?= e($label) ?> (<?= $counts[$key] ?? 0 ?>)
            </a>
        <?php endforeach; ?>
    </div>

    <form method="get" action="<?= url('/admin/orders') ?>" class="flex gap-2">
        <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
        <input type="search" name="q" value="<?= e($search) ?>" placeholder="Código, cliente o teléfono..." class="field py-2 text-xs sm:w-56">
        <button type="submit" class="btn-soft py-2 text-xs">Buscar</button>
    </form>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-sand bg-cream text-xs uppercase tracking-wider text-espresso-600">
                <tr>
                    <th class="px-4 py-3.5">Código</th>
                    <th class="px-4 py-3.5">Cliente</th>
                    <th class="px-4 py-3.5">Entrega / Pago</th>
                    <th class="px-4 py-3.5">Ítems</th>
                    <th class="px-4 py-3.5">Total</th>
                    <th class="px-4 py-3.5">Pago</th>
                    <th class="px-4 py-3.5">Estado</th>
                    <th class="px-4 py-3.5 text-right">Acción</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand">
                <?php if (empty($orders)): ?>
                    <tr><td colspan="8" class="px-5 py-10 text-center text-espresso-500">No hay pedidos que coincidan con el filtro actual.</td></tr>
                <?php endif; ?>
                <?php foreach ($orders as $o): ?>
                    <tr class="hover:bg-cream/60">
                        <td class="px-4 py-3">
                            <a href="<?= url('/admin/orders/' . (int) $o['id']) ?>" class="font-bold text-espresso-950 hover:text-caramel-700"><?= e($o['code']) ?></a>
                            <p class="text-[11px] text-espresso-500"><?= e(format_date_es((string) $o['created_at'])) ?></p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-espresso-950"><?= e($o['customer_name']) ?></p>
                            <p class="text-xs text-espresso-500"><?= e($o['customer_phone']) ?></p>
                        </td>
                        <td class="px-4 py-3 text-xs text-espresso-700">
                            <p class="font-medium"><?= e(delivery_method_label((string) $o['delivery_method'])) ?></p>
                            <p class="text-espresso-500"><?= e(payment_method_label((string) $o['payment_method'])) ?></p>
                        </td>
                        <td class="px-4 py-3 text-espresso-700"><?= (int) $o['items_count'] ?></td>
                        <td class="px-4 py-3 font-bold text-espresso-950"><?= e(money((float) $o['total'], true)) ?></td>
                        <td class="px-4 py-3">
                            <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-semibold <?= payment_status_badge((string) $o['payment_status']) ?>">
                                <?= e(payment_status_label((string) $o['payment_status'])) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-semibold <?= order_status_badge((string) $o['status']) ?>">
                                <?= e(order_status_label((string) $o['status'])) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="<?= url('/admin/orders/' . (int) $o['id']) ?>" class="inline-flex rounded-lg border border-sand px-3 py-1.5 text-xs font-semibold text-espresso-800 hover:bg-latte">Ver detalle</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
