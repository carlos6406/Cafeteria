<?php
/** @var array $order */
/** @var array $items */
/** @var array $history */
/** @var array $allowedNext */
?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <a href="<?= url('/admin/orders') ?>" class="inline-flex items-center gap-1.5 text-sm font-semibold text-espresso-700 hover:text-espresso-950">
        <?= icon('arrow-left', 'h-4 w-4') ?> Volver a pedidos
    </a>
    <a href="<?= url('/pedido/' . rawurlencode((string) $order['code'])) ?>" target="_blank" class="btn-soft py-2 text-xs">
        <?= icon('external', 'h-3.5 w-3.5') ?> Ver enlace de seguimiento
    </a>
</div>

<div class="grid gap-6 lg:grid-cols-[1.4fr_0.9fr] lg:items-start">
    <div class="space-y-6">
        <!-- Cabecera + ítems -->
        <div class="admin-card p-6">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-sand pb-5">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-caramel-700">Código único</p>
                    <h2 class="font-display text-2xl font-bold text-espresso-950"><?= e($order['code']) ?></h2>
                    <p class="text-xs text-espresso-500">Fecha: <?= e(format_date_es((string) $order['created_at'])) ?></p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full border px-3 py-1 text-xs font-semibold <?= order_status_badge((string) $order['status']) ?>">
                        <?= e(order_status_label((string) $order['status'])) ?>
                    </span>
                    <span class="rounded-full border px-3 py-1 text-xs font-semibold <?= payment_status_badge((string) $order['payment_status']) ?>">
                        Pago: <?= e(payment_status_label((string) $order['payment_status'])) ?>
                    </span>
                </div>
            </div>

            <div class="mt-5 grid gap-5 sm:grid-cols-2 text-sm">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-espresso-500">Cliente</h3>
                    <p class="mt-1 font-semibold text-espresso-950"><?= e($order['customer_name']) ?></p>
                    <p class="text-espresso-700"><?= e($order['customer_phone']) ?></p>
                    <?php if (!empty($order['customer_email'])): ?>
                        <p class="text-espresso-600"><?= e($order['customer_email']) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($order['customer_id'])): ?>
                        <a href="<?= url('/admin/customers/' . (int) $order['customer_id']) ?>" class="mt-1 inline-block text-xs font-semibold text-caramel-700 hover:underline">Ver ficha del cliente →</a>
                    <?php endif; ?>
                </div>
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-espresso-500">Entrega y pago</h3>
                    <p class="mt-1 font-semibold text-espresso-950"><?= e(delivery_method_label((string) $order['delivery_method'])) ?></p>
                    <?php if (!empty($order['delivery_address'])): ?>
                        <p class="text-espresso-700"><?= e($order['delivery_address']) ?></p>
                    <?php endif; ?>
                    <p class="text-espresso-700">Método de pago: <strong><?= e(payment_method_label((string) $order['payment_method'])) ?></strong></p>
                </div>
            </div>

            <div class="mt-6 border-t border-sand pt-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-espresso-500 mb-3">Detalle histórico de productos</h3>
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-sand text-xs text-espresso-500">
                        <tr>
                            <th class="pb-2">Producto</th>
                            <th class="pb-2 text-right">Precio unit.</th>
                            <th class="pb-2 text-right">Cant.</th>
                            <th class="pb-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand">
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="py-2.5 font-medium text-espresso-950"><?= e($item['product_name']) ?></td>
                                <td class="py-2.5 text-right text-espresso-700"><?= e(money((float) $item['unit_price'], true)) ?></td>
                                <td class="py-2.5 text-right text-espresso-700"><?= (int) $item['quantity'] ?></td>
                                <td class="py-2.5 text-right font-semibold text-espresso-950"><?= e(money((float) $item['line_total'], true)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="mt-4 space-y-1.5 border-t border-sand pt-4 text-sm">
                    <div class="flex justify-between text-espresso-700">
                        <span>Subtotal</span>
                        <span><?= e(money((float) $order['subtotal'], true)) ?></span>
                    </div>
                    <?php if ((float) $order['discount'] > 0): ?>
                        <div class="flex justify-between text-emerald-700 font-semibold">
                            <span>Descuento <?= !empty($order['promotion_code']) ? '(' . e($order['promotion_code']) . ')' : '' ?></span>
                            <span>− <?= e(money((float) $order['discount'], true)) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="flex justify-between pt-2 font-display text-2xl font-bold text-espresso-950">
                        <span>Total</span>
                        <span><?= e(money((float) $order['total'], true)) ?></span>
                    </div>
                </div>
            </div>

            <?php if (!empty($order['notes'])): ?>
                <div class="mt-5 rounded-xl border border-sand bg-cream p-4 text-xs text-espresso-700">
                    <strong>Observaciones del cliente:</strong> <?= e($order['notes']) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Historial -->
        <div class="admin-card p-6">
            <h3 class="font-display text-lg font-semibold text-espresso-950">Historial de estados</h3>
            <ul class="mt-4 space-y-3 text-sm">
                <?php foreach ($history as $h): ?>
                    <li class="flex items-start justify-between gap-3 rounded-xl border border-sand bg-cream px-4 py-3">
                        <div>
                            <span class="rounded-full border px-2 py-0.5 text-[10px] font-semibold <?= order_status_badge((string) $h['status']) ?>"><?= e(order_status_label((string) $h['status'])) ?></span>
                            <p class="mt-1 text-xs text-espresso-700"><?= e($h['note']) ?></p>
                        </div>
                        <span class="shrink-0 text-[11px] text-espresso-500"><?= e(format_date_es((string) $h['created_at'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="space-y-6">
        <!-- Actualizar estado del pedido -->
        <div class="admin-card p-6">
            <h3 class="font-display text-lg font-semibold text-espresso-950">Actualizar estado del pedido</h3>
            <?php if (empty($allowedNext)): ?>
                <p class="mt-3 rounded-xl border border-sand bg-cream p-4 text-xs text-espresso-600">
                    Este pedido está en estado final (<strong><?= e(order_status_label((string) $order['status'])) ?></strong>) y no admite más cambios de estado.
                </p>
            <?php else: ?>
                <form method="post" action="<?= url('/admin/orders/' . (int) $order['id'] . '/status') ?>" class="mt-4 space-y-3">
                    <?= csrf_field() ?>
                    <div>
                        <label class="label" for="next-status">Siguiente estado válido</label>
                        <select id="next-status" name="status" class="field">
                            <?php foreach ($allowedNext as $st): ?>
                                <option value="<?= e($st) ?>"><?= e(order_status_label($st)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="label" for="status-note">Nota interna (opcional)</label>
                        <input id="status-note" name="note" class="field" placeholder="Ej. Entregado por motorizado">
                    </div>
                    <button type="submit" class="btn-primary w-full">Guardar estado</button>
                </form>
            <?php endif; ?>
        </div>

        <!-- Actualizar estado de pago -->
        <div class="admin-card p-6">
            <h3 class="font-display text-lg font-semibold text-espresso-950">Estado del pago</h3>
            <form method="post" action="<?= url('/admin/orders/' . (int) $order['id'] . '/payment') ?>" class="mt-4 space-y-3">
                <?= csrf_field() ?>
                <select name="payment_status" class="field">
                    <option value="pending" <?= $order['payment_status'] === 'pending' ? 'selected' : '' ?>>Pendiente</option>
                    <option value="paid" <?= $order['payment_status'] === 'paid' ? 'selected' : '' ?>>Pagado</option>
                    <option value="refunded" <?= $order['payment_status'] === 'refunded' ? 'selected' : '' ?>>Reembolsado</option>
                </select>
                <button type="submit" class="btn-soft w-full">Actualizar pago</button>
            </form>
        </div>
    </div>
</div>
