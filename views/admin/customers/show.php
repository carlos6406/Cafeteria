<?php
/** @var array $customer */
/** @var array $orders */
/** @var float $totalSpent */
?>
<div class="mb-5">
    <a href="<?= url('/admin/customers') ?>" class="inline-flex items-center gap-1.5 text-sm font-semibold text-espresso-700 hover:text-espresso-950">
        <?= icon('arrow-left', 'h-4 w-4') ?> Volver a clientes
    </a>
</div>

<div class="grid gap-6 lg:grid-cols-[0.9fr_1.4fr] lg:items-start">
    <div class="admin-card p-6">
        <h2 class="font-display text-xl font-semibold text-espresso-950">Datos del cliente</h2>
        <p class="mt-1 text-xs text-espresso-500">Teléfono único: <strong><?= e($customer['phone']) ?></strong></p>

        <form method="post" action="<?= url('/admin/customers/' . (int) $customer['id']) ?>" class="mt-4 space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="label" for="c-name">Nombre</label>
                <input id="c-name" name="name" required value="<?= e($customer['name']) ?>" class="field">
            </div>
            <div>
                <label class="label" for="c-email">Correo</label>
                <input id="c-email" name="email" type="email" value="<?= e($customer['email']) ?>" class="field">
            </div>
            <div>
                <label class="label" for="c-addr">Dirección habitual</label>
                <input id="c-addr" name="default_address" value="<?= e($customer['default_address']) ?>" class="field">
            </div>
            <div>
                <label class="label" for="c-notes">Notas internas</label>
                <textarea id="c-notes" name="notes" rows="3" class="field"><?= e($customer['notes']) ?></textarea>
            </div>
            <button type="submit" class="btn-primary w-full">Guardar cambios</button>
        </form>
    </div>

    <div class="admin-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <h2 class="font-display text-xl font-semibold text-espresso-950">Historial de pedidos (<?= count($orders) ?>)</h2>
            <span class="rounded-full bg-latte px-3.5 py-1 text-xs font-bold text-espresso-900">Total comprado: <?= e(money($totalSpent, true)) ?></span>
        </div>

        <?php if (empty($orders)): ?>
            <p class="rounded-xl border border-dashed border-sand bg-cream p-6 text-center text-xs text-espresso-500">Sin pedidos registrados.</p>
        <?php else: ?>
            <ul class="divide-y divide-sand text-sm">
                <?php foreach ($orders as $o): ?>
                    <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                        <div>
                            <a href="<?= url('/admin/orders/' . (int) $o['id']) ?>" class="font-semibold text-espresso-950 hover:text-caramel-700"><?= e($o['code']) ?></a>
                            <p class="text-xs text-espresso-500"><?= e(format_date_es((string) $o['created_at'])) ?> · <?= e(delivery_method_label((string) $o['delivery_method'])) ?></p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-semibold <?= order_status_badge((string) $o['status']) ?>"><?= e(order_status_label((string) $o['status'])) ?></span>
                            <span class="font-bold text-espresso-950"><?= e(money((float) $o['total'], true)) ?></span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
