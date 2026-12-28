<div id="cart-drawer" role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title" data-currency="<?= e(currency_symbol()) ?>" class="fixed inset-0 z-50 hidden">
    <div data-cart-backdrop class="fixed inset-0 bg-espresso-950/60 backdrop-blur-sm"></div>

    <aside class="fixed inset-y-0 right-0 flex w-full max-w-md flex-col border-l border-sand bg-cream text-ink shadow-2xl">
        <div class="flex items-center justify-between gap-4 border-b border-sand bg-white px-6 py-5">
            <div>
                <h2 id="cart-drawer-title" class="flex items-center gap-2 font-display text-xl font-semibold text-espresso-900">
                    <?= icon('bag', 'h-5 w-5 text-caramel-600') ?>
                    <span>Tu pedido</span>
                </h2>
                <p class="mt-0.5 text-xs text-espresso-500">Revisa tu carrito antes de finalizar.</p>
            </div>
            <button type="button" data-cart-close aria-label="Cerrar carrito" class="flex h-9 w-9 items-center justify-center rounded-full text-espresso-500 hover:bg-latte hover:text-espresso-950">
                <?= icon('close', 'h-5 w-5') ?>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-6 py-5">
            <div data-cart-warnings class="hidden mb-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-medium text-amber-900 space-y-1"></div>

            <div data-cart-empty class="flex h-full flex-col items-center justify-center py-12 text-center">
                <span class="flex h-16 w-16 items-center justify-center rounded-full bg-latte text-caramel-600">
                    <?= icon('coffee', 'h-8 w-8') ?>
                </span>
                <p class="mt-4 font-display text-lg font-semibold text-espresso-900">Tu carrito está vacío</p>
                <p class="mt-1 max-w-xs text-sm text-espresso-500">Explora nuestro menú de cafés, desayunos y pastelería.</p>
                <a href="<?= url('/menu') ?>" data-cart-close class="btn-primary mt-6">Ver menú <?= icon('arrow-right', 'h-4 w-4') ?></a>
            </div>

            <div data-cart-items class="hidden space-y-3"></div>
        </div>

        <div data-cart-footer class="hidden border-t border-sand bg-white px-6 py-5">
            <div class="space-y-1.5 text-sm">
                <div class="flex items-center justify-between text-espresso-600">
                    <span>Subtotal</span>
                    <span data-cart-subtotal class="font-medium"><?= e(currency_symbol()) ?> 0,00</span>
                </div>
                <div class="flex items-center justify-between border-t border-sand pt-2">
                    <span class="font-semibold text-espresso-900">Total estimado</span>
                    <span data-cart-total class="font-display text-2xl font-bold text-espresso-950"><?= e(currency_symbol()) ?> 0,00</span>
                </div>
            </div>
            <div class="mt-4 space-y-2">
                <a href="<?= url('/checkout') ?>" data-cart-checkout-link class="btn-primary w-full">
                    Finalizar pedido <?= icon('arrow-right', 'h-4 w-4') ?>
                </a>
                <button type="button" data-cart-clear class="block w-full pt-1 text-center text-xs font-medium text-espresso-500 underline hover:text-red-700">
                    Vaciar carrito
                </button>
            </div>
        </div>
    </aside>
</div>
