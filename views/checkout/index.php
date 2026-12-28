<?php
/** @var array $paymentMethods */
/** @var string|null $error */
$qrImage = trim(setting('qr_image', ''));
$oldDelivery = old('delivery_method', 'pickup');
$oldPayment = old('payment_method', $paymentMethods[0]['key'] ?? 'efectivo');
?>
<section class="bg-espresso-950 py-12 text-white">
    <div class="container-x">
        <span class="badge-dark">Checkout</span>
        <h1 class="mt-2 font-display text-4xl font-semibold">Finalizar pedido</h1>
        <p class="mt-1 text-sm text-espresso-200">Completa tus datos para registrar tu pedido y obtener tu código de seguimiento.</p>
    </div>
</section>

<section class="container-x py-10 sm:py-14">
    <?php if ($error): ?>
        <div class="mb-6 flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-800">
            <?= icon('alert', 'h-5 w-5 shrink-0') ?><span><?= e($error) ?></span>
        </div>
    <?php endif; ?>

    <!-- Estado carrito vacío -->
    <div id="checkout-empty" class="hidden card p-12 text-center">
        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-latte text-caramel-700"><?= icon('bag', 'h-8 w-8') ?></span>
        <h2 class="mt-4 font-display text-2xl font-semibold text-espresso-950">Tu carrito está vacío</h2>
        <p class="mt-2 text-sm text-espresso-600">Agrega cafés, desayunos o postres desde nuestro menú antes de continuar.</p>
        <a href="<?= url('/menu') ?>" class="btn-primary mt-6">Ir al menú</a>
    </div>

    <form id="checkout-form" method="post" action="<?= url('/checkout') ?>">
        <?= csrf_field() ?>
        <input type="hidden" id="checkout-cart-json" name="cart_json" value="[]">

        <div id="checkout-grid" class="grid gap-8 lg:grid-cols-[1.35fr_0.95fr] lg:items-start">
            <div class="space-y-6">
                <!-- Datos del cliente -->
                <div class="card p-6 sm:p-8">
                    <h2 class="font-display text-xl font-semibold text-espresso-950">1. Tus datos</h2>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="co-name">Nombre completo *</label>
                            <input id="co-name" name="name" required value="<?= e(old('name')) ?>" class="field" placeholder="Tu nombre">
                        </div>
                        <div>
                            <label class="label" for="co-phone">Teléfono / WhatsApp *</label>
                            <input id="co-phone" name="phone" required value="<?= e(old('phone')) ?>" class="field" placeholder="+591 64866872">
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="label" for="co-email">Correo electrónico (opcional)</label>
                        <input id="co-email" name="email" type="email" value="<?= e(old('email')) ?>" class="field" placeholder="correo@ejemplo.com">
                    </div>
                </div>

                <!-- Método de entrega -->
                <div class="card p-6 sm:p-8">
                    <h2 class="font-display text-xl font-semibold text-espresso-950">2. Método de entrega</h2>
                    <div class="mt-5 grid gap-3 sm:grid-cols-3">
                        <?php
                        $deliveryOpts = [
                            ['value' => 'dine_in',  'label' => 'Consumir en el local', 'desc' => 'Te lo servimos en mesa', 'icon' => 'utensils'],
                            ['value' => 'pickup',   'label' => 'Recoger en cafetería', 'desc' => 'Sin espera en barra',    'icon' => 'store'],
                            ['value' => 'delivery', 'label' => 'Delivery',             'desc' => 'A tu dirección',         'icon' => 'truck'],
                        ];
                        foreach ($deliveryOpts as $opt):
                        ?>
                            <label class="cursor-pointer rounded-2xl border border-sand bg-cream p-4 transition has-[:checked]:border-primary has-[:checked]:bg-white has-[:checked]:ring-2 has-[:checked]:ring-caramel-200">
                                <input type="radio" name="delivery_method" value="<?= $opt['value'] ?>" <?= $oldDelivery === $opt['value'] ? 'checked' : '' ?> class="sr-only">
                                <span class="text-caramel-700"><?= icon($opt['icon'], 'h-5 w-5') ?></span>
                                <p class="mt-2 text-sm font-semibold text-espresso-950"><?= e($opt['label']) ?></p>
                                <p class="text-xs text-espresso-500"><?= e($opt['desc']) ?></p>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div id="checkout-address-wrap" class="mt-4 <?= $oldDelivery === 'delivery' ? '' : 'hidden' ?>">
                        <label class="label" for="checkout-address">Dirección de entrega *</label>
                        <input id="checkout-address" name="delivery_address" value="<?= e(old('delivery_address')) ?>" class="field" placeholder="Calle, número, distrito y referencia">
                    </div>
                </div>

                <!-- Método de pago -->
                <div class="card p-6 sm:p-8">
                    <h2 class="font-display text-xl font-semibold text-espresso-950">3. Método de pago</h2>
                    <p class="mt-1 text-xs text-espresso-500">El pago se confirma directamente con la cafetería. No se realizan cobros automáticos en línea.</p>
                    <div class="mt-5 space-y-3">
                        <?php foreach ($paymentMethods as $pm): ?>
                            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-sand bg-cream p-4 transition has-[:checked]:border-primary has-[:checked]:bg-white has-[:checked]:ring-2 has-[:checked]:ring-caramel-200">
                                <input type="radio" name="payment_method" value="<?= e($pm['key']) ?>" <?= $oldPayment === $pm['key'] ? 'checked' : '' ?> class="mt-1 h-4 w-4 accent-espresso-800">
                                <div>
                                    <p class="text-sm font-semibold text-espresso-950"><?= e($pm['label']) ?></p>
                                    <?php if (!empty($pm['instructions'])): ?>
                                        <p class="text-xs text-espresso-600"><?= e($pm['instructions']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($qrImage !== ''): ?>
                        <div class="mt-5 flex flex-wrap items-center gap-4 rounded-2xl border border-sand bg-latte/50 p-4">
                            <img src="<?= e(upload_path($qrImage)) ?>" alt="QR de pago" class="h-24 w-24 rounded-xl border border-sand bg-white object-contain p-1">
                            <div class="text-xs text-espresso-700">
                                <p class="font-semibold text-espresso-950">Código QR disponible</p>
                                <p class="mt-0.5">Si eliges pago con QR, podrás escanearlo y confirmar tu comprobante tras registrar el pedido.</p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mt-5">
                        <label class="label" for="co-notes">Observaciones del pedido (opcional)</label>
                        <textarea id="co-notes" name="notes" rows="2" class="field" placeholder="Leche vegetal, sin azúcar, cubiertos, etc."><?= e(old('notes')) ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Resumen -->
            <aside class="card p-6 sm:p-7 lg:sticky lg:top-24">
                <h2 class="font-display text-xl font-semibold text-espresso-950">Resumen del pedido</h2>
                <div id="checkout-warnings" class="hidden mt-3 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs font-medium text-amber-900 space-y-1"></div>

                <div id="checkout-items" class="mt-4 divide-y divide-sand"></div>

                <!-- Código promocional -->
                <div class="mt-5 border-t border-sand pt-4">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-espresso-600" for="checkout-promo-code">Código promocional</label>
                    <div class="flex gap-2">
                        <input id="checkout-promo-code" name="promo_code" value="<?= e(old('promo_code')) ?>" placeholder="Ej. BIENVENIDO" class="field py-2.5 text-xs uppercase">
                        <button type="button" id="checkout-apply-promo" class="btn-soft py-2.5 px-4 text-xs">Aplicar</button>
                    </div>
                    <p id="checkout-promo-msg" class="mt-1.5 text-xs text-espresso-500"></p>
                </div>

                <div class="mt-5 space-y-2 border-t border-sand pt-4 text-sm">
                    <div class="flex justify-between text-espresso-700">
                        <span>Subtotal</span>
                        <span id="checkout-subtotal" class="font-medium"><?= e(currency_symbol()) ?> 0,00</span>
                    </div>
                    <div id="checkout-discount-row" class="hidden flex justify-between text-emerald-700 font-semibold">
                        <span>Descuento</span>
                        <span id="checkout-discount">− <?= e(currency_symbol()) ?> 0,00</span>
                    </div>
                    <div class="flex justify-between border-t border-sand pt-3">
                        <span class="font-semibold text-espresso-950">Total</span>
                        <span id="checkout-total" class="font-display text-2xl font-bold text-primary"><?= e(currency_symbol()) ?> 0,00</span>
                    </div>
                </div>

                <button type="submit" id="checkout-submit" class="btn-primary mt-6 w-full py-3.5">
                    Confirmar pedido <?= icon('check', 'h-4 w-4') ?>
                </button>
                <a href="<?= url('/menu') ?>" class="mt-3 block text-center text-xs font-medium text-espresso-600 hover:underline">Seguir agregando productos</a>
            </aside>
        </div>
    </form>
</section>
