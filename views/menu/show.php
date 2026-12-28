<?php
/** @var array $product */
/** @var array $images */
/** @var array $related */
$p = $product;
$stockQty = isset($p['stock_qty']) && $p['stock_qty'] !== null ? (int) $p['stock_qty'] : null;
$inStock = ((int) ($p['in_stock'] ?? 1) === 1) && ($stockQty === null || $stockQty > 0);
$primaryImg = !empty($images[0]['path']) ? upload_path((string) $images[0]['path']) : '';
$cartPayload = json_encode([
    'id' => (int) $p['id'],
    'name' => (string) $p['name'],
    'price' => (float) $p['price'],
    'image' => $primaryImg,
    'url' => url('/menu/' . (int) $p['id']),
    'stock_qty' => $stockQty,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>
<section class="container-x py-10 sm:py-14">
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-espresso-500">
        <a href="<?= url('/') ?>" class="hover:text-espresso-900">Inicio</a>
        <span>/</span>
        <a href="<?= url('/menu') ?>" class="hover:text-espresso-900">Menú</a>
        <?php if (!empty($p['category_name'])): ?>
            <span>/</span>
            <a href="<?= url('/menu?categoria=' . rawurlencode((string) $p['category_slug'])) ?>" class="hover:text-espresso-900"><?= e($p['category_name']) ?></a>
        <?php endif; ?>
        <span>/</span>
        <span class="font-semibold text-espresso-900"><?= e($p['name']) ?></span>
    </nav>

    <div class="grid gap-10 lg:grid-cols-2 lg:items-start">
        <div>
            <div class="overflow-hidden rounded-4xl border border-sand bg-latte shadow-card aspect-square">
                <?php if ($primaryImg !== ''): ?>
                    <img id="product-main-image" src="<?= e($primaryImg) ?>" alt="<?= e($p['name']) ?>" class="h-full w-full object-cover">
                <?php else: ?>
                    <div class="flex h-full w-full items-center justify-center text-espresso-400">
                        <?= icon('coffee', 'h-20 w-20') ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (count($images) > 1): ?>
                <div class="mt-4 flex flex-wrap gap-3">
                    <?php foreach ($images as $idx => $img): ?>
                        <?php $src = upload_path((string) $img['path']); ?>
                        <button type="button" data-gallery-thumb data-src="<?= e($src) ?>" class="h-20 w-20 overflow-hidden rounded-2xl border-2 transition <?= $idx === 0 ? 'border-caramel-500' : 'border-transparent hover:border-sand' ?>">
                            <img src="<?= e($src) ?>" alt="<?= e($p['name']) ?>" class="h-full w-full object-cover">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="card p-7 sm:p-9">
            <div class="flex flex-wrap items-center gap-2">
                <?php if (!empty($p['category_name'])): ?>
                    <span class="badge"><?= e($p['category_name']) ?></span>
                <?php endif; ?>
                <?php if ((int) $p['featured'] === 1): ?>
                    <span class="rounded-full bg-caramel-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-caramel-800">Destacado</span>
                <?php endif; ?>
                <span class="rounded-full border px-3 py-1 text-[11px] font-semibold <?= $inStock ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-red-200 bg-red-50 text-red-700' ?>">
                    <?= $inStock ? 'Disponible' : 'Agotado' ?>
                </span>
            </div>

            <h1 class="mt-4 font-display text-3xl font-semibold text-espresso-950 sm:text-4xl"><?= e($p['name']) ?></h1>
            <p class="mt-3 font-display text-3xl font-bold text-primary"><?= e(money((float) $p['price'], true)) ?></p>

            <?php if (!empty($p['description'])): ?>
                <p class="mt-5 text-sm leading-relaxed text-espresso-700 sm:text-base"><?= nl2br(e($p['description'])) ?></p>
            <?php endif; ?>

            <div class="mt-6 flex flex-wrap gap-4 border-y border-sand py-4 text-xs text-espresso-600">
                <?php if (!empty($p['prep_time_minutes'])): ?>
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        <?= icon('clock', 'h-4 w-4 text-caramel-600') ?>
                        Preparación aprox.: <?= (int) $p['prep_time_minutes'] ?> min
                    </span>
                <?php endif; ?>
                <?php if ($stockQty !== null): ?>
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        <?= icon('layers', 'h-4 w-4 text-caramel-600') ?>
                        <?= $stockQty > 0 ? "$stockQty unidad(es) en stock" : 'Sin stock disponible' ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="mt-6" data-detail-cart data-max-stock="<?= $stockQty !== null ? $stockQty : '' ?>">
                <div class="flex flex-wrap items-center gap-4">
                    <div class="inline-flex items-center rounded-full border border-sand bg-cream p-1">
                        <button type="button" data-qty-dec class="h-10 w-10 rounded-full text-lg font-bold text-espresso-900 hover:bg-latte disabled:opacity-40">−</button>
                        <span data-qty-value class="min-w-[2.5rem] text-center text-base font-bold">1</span>
                        <button type="button" data-qty-inc class="h-10 w-10 rounded-full text-lg font-bold text-espresso-900 hover:bg-latte disabled:opacity-40">+</button>
                    </div>
                    <button type="button" data-detail-add data-product="<?= e($cartPayload ?: '{}') ?>" <?= $inStock ? '' : 'disabled' ?> class="btn-primary flex-1 py-3.5">
                        <?= icon('bag', 'h-4 w-4') ?>
                        <span><?= $inStock ? 'Agregar al carrito' : 'Producto agotado' ?></span>
                    </button>
                </div>
                <a href="<?= url('/checkout') ?>" class="btn-soft mt-3 w-full">Ir al checkout</a>
            </div>
        </div>
    </div>

    <?php if (!empty($related)): ?>
        <div class="mt-16">
            <h2 class="font-display text-2xl font-semibold text-espresso-950 sm:text-3xl">También te puede gustar</h2>
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <?php foreach ($related as $item): ?>
                    <?php render_partial('partials/product-card', ['product' => $item]); ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</section>
