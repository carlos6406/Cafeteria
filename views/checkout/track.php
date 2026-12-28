<?php
/** @var array $order */
/** @var array $items */
/** @var array $history */
/** @var string|null $created */
/** @var bool $clearCart */

$flow = $order['delivery_method'] === 'delivery'
    ? ['pending', 'confirmed', 'preparing', 'on_the_way', 'delivered']
    : ['pending', 'confirmed', 'preparing', 'ready', 'delivered'];
$currentIdx = array_search($order['status'], $flow, true);
$isCancelled = $order['status'] === 'cancelled';

$waLines = array_map(
    static fn (array $i): string => '• ' . $i['quantity'] . 'x ' . $i['product_name'] . ' (' . money((float) $i['line_total'], true) . ')',
    $items
);
$waMsg = "¡Hola " . setting('brand_name') . "! Acabo de registrar el pedido *" . $order['code'] . "*:\n\n"
    . implode("\n", $waLines)
    . "\n\nTotal: " . money((float) $order['total'], true)
    . "\nEntrega: " . delivery_method_label((string) $order['delivery_method'])
    . "\nPago: " . payment_method_label((string) $order['payment_method']);
?>
<section class="container-x py-12 sm:py-16" <?= $clearCart ? 'data-clear-cart-now="1"' : '' ?>>
    <div class="mx-auto max-w-3xl">
        <?php if ($created): ?>
            <div class="mb-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-6 text-center text-emerald-900">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-600 text-white"><?= icon('check', 'h-6 w-6') ?></span>
                <h2 class="mt-3 font-display text-2xl font-semibold"><?= e($created) ?></h2>
                <p class="mt-1 text-sm text-emerald-800">Guarda tu código de seguimiento para consultar el estado de tu pedido.</p>
            </div>
        <?php endif; ?>

        <div class="card p-7 sm:p-9">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-sand pb-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-caramel-600">Seguimiento de pedido</p>
                    <h1 class="mt-1 font-display text-3xl font-bold text-espresso-950"><?= e($order['code']) ?></h1>
                    <p class="mt-1 text-xs text-espresso-500">Registrado el <?= e(format_date_es((string) $order['created_at'])) ?></p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full border px-3.5 py-1.5 text-xs font-semibold <?= order_status_badge((string) $order['status']) ?>">
                        <?= e(order_status_label((string) $order['status'])) ?>
                    </span>
                    <span class="rounded-full border px-3.5 py-1.5 text-xs font-semibold <?= payment_status_badge((string) $order['payment_status']) ?>">
                        Pago: <?= e(payment_status_label((string) $order['payment_status'])) ?>
                    </span>
                </div>
            </div>

            <?php if (!$isCancelled): ?>
                <div class="my-7 grid grid-cols-5 gap-2">
                    <?php foreach ($flow as $idx => $step): ?>
                        <?php $done = $currentIdx !== false && $idx <= $currentIdx; ?>
                        <div class="text-center">
                            <div class="mx-auto h-2 w-full rounded-full <?= $done ? 'bg-caramel-500' : 'bg-sand' ?>"></div>
                            <p class="mt-2 text-[10px] font-semibold leading-tight <?= $done ? 'text-espresso-950' : 'text-espresso-400' ?>"><?= e(order_status_label($step)) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="my-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-800">
                    Este pedido ha sido cancelado.
                </div>
            <?php endif; ?>

            <div class="grid gap-6 sm:grid-cols-2 border-t border-sand pt-6 text-sm">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-caramel-700">Cliente</h3>
                    <p class="mt-1.5 font-semibold text-espresso-950"><?= e($order['customer_name']) ?></p>
                    <p class="text-espresso-600"><?= e($order['customer_phone']) ?></p>
                    <?php if (!empty($order['customer_email'])): ?>
                        <p class="text-espresso-600"><?= e($order['customer_email']) ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-caramel-700">Entrega y pago</h3>
                    <p class="mt-1.5 font-semibold text-espresso-950"><?= e(delivery_method_label((string) $order['delivery_method'])) ?></p>
                    <?php if (!empty($order['delivery_address'])): ?>
                        <p class="text-espresso-600"><?= e($order['delivery_address']) ?></p>
                    <?php endif; ?>
                    <p class="text-espresso-600">Pago: <?= e(payment_method_label((string) $order['payment_method'])) ?></p>
                </div>
            </div>

            <div class="mt-6 border-t border-sand pt-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-caramel-700">Productos</h3>
                <ul class="mt-3 divide-y divide-sand text-sm">
                    <?php foreach ($items as $item): ?>
                        <li class="flex items-center justify-between py-2.5">
                            <span><strong><?= (int) $item['quantity'] ?>×</strong> <?= e($item['product_name']) ?> <span class="text-xs text-espresso-500">(<?= e(money((float) $item['unit_price'], true)) ?> c/u)</span></span>
                            <span class="font-semibold text-espresso-950"><?= e(money((float) $item['line_total'], true)) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="mt-4 space-y-1.5 border-t border-sand pt-4 text-sm">
                    <div class="flex justify-between text-espresso-600">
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
                <div class="mt-5 rounded-2xl border border-sand bg-cream p-4 text-xs text-espresso-700">
                    <strong>Observaciones:</strong> <?= e($order['notes']) ?>
                </div>
            <?php endif; ?>

            <div class="mt-7 flex flex-wrap gap-3">
                <?php if (setting('whatsapp_number')): ?>
                    <a href="<?= e(whatsapp_link($waMsg)) ?>" target="_blank" rel="noopener" class="btn bg-[#25d366] text-white hover:bg-[#1ebe5a]">
                        <?= icon('whatsapp', 'h-4 w-4') ?><span>Enviar detalle por WhatsApp</span>
                    </a>
                <?php endif; ?>
                <a href="<?= url('/menu') ?>" class="btn-outline">Volver al menú</a>
            </div>
        </div>
    </div>
</section>
