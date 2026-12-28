<?php
/** @var array $product */
$p = $product;
$id = (int) $p['id'];
$stockQty = isset($p['stock_qty']) && $p['stock_qty'] !== null ? (int) $p['stock_qty'] : null;
$inStock = ((int) ($p['in_stock'] ?? 1) === 1) && ($stockQty === null || $stockQty > 0);
$priceNum = (float) ($p['price'] ?? 0);
$imgUrl = !empty($p['image']) ? upload_path((string) $p['image']) : '';
$detailUrl = url('/menu/' . $id);
$categoryName = trim((string) ($p['category_name'] ?? ''));
$featured = (int) ($p['featured'] ?? 0) === 1;

$cartPayload = json_encode([
    'id' => $id,
    'name' => (string) $p['name'],
    'price' => $priceNum,
    'image' => $imgUrl,
    'url' => $detailUrl,
    'stock_qty' => $stockQty,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>
<article class="card-hover group flex h-full flex-col overflow-hidden">
    <a href="<?= e($detailUrl) ?>" class="relative block aspect-square w-full overflow-hidden bg-latte">
        <?php if ($imgUrl !== ''): ?>
            <img src="<?= e($imgUrl) ?>" alt="<?= e($p['name']) ?>" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105 <?= $inStock ? '' : 'grayscale opacity-70' ?>">
        <?php else: ?>
            <div class="flex h-full w-full flex-col items-center justify-center gap-2 bg-espresso-100 p-6 text-center text-espresso-500">
                <?= icon('coffee', 'h-10 w-10') ?>
                <span class="text-xs font-medium"><?= e($p['name']) ?></span>
            </div>
        <?php endif; ?>

        <div class="absolute left-3 top-3 flex flex-wrap gap-1.5">
            <?php if (!$inStock): ?>
                <span class="rounded-full bg-espresso-950/90 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white">Agotado</span>
            <?php elseif ($featured): ?>
                <span class="rounded-full bg-caramel-600/95 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white">Destacado</span>
            <?php endif; ?>
        </div>
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center justify-between gap-2">
            <?php if ($categoryName !== ''): ?>
                <span class="text-[11px] font-bold uppercase tracking-[0.14em] text-caramel-600"><?= e($categoryName) ?></span>
            <?php endif; ?>
            <?php if (!empty($p['prep_time_minutes'])): ?>
                <span class="inline-flex items-center gap-1 text-[11px] text-espresso-500">
                    <?= icon('clock', 'h-3 w-3') ?><?= (int) $p['prep_time_minutes'] ?> min
                </span>
            <?php endif; ?>
        </div>

        <a href="<?= e($detailUrl) ?>" class="mt-1.5 line-clamp-2 font-display text-lg font-semibold leading-snug text-espresso-950 transition group-hover:text-caramel-700">
            <?= e($p['name']) ?>
        </a>

        <?php if (!empty($p['description'])): ?>
            <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-espresso-600"><?= e($p['description']) ?></p>
        <?php endif; ?>

        <div class="mt-auto flex items-center justify-between gap-2 pt-4">
            <div class="min-w-0">
                <p class="text-lg font-bold text-espresso-950 whitespace-nowrap"><?= e(money($priceNum, true)) ?></p>
                <p class="text-[11px] font-medium <?= $inStock ? 'text-sage' : 'text-red-700' ?>">
                    <?= $inStock ? ($stockQty !== null && $stockQty <= 5 ? "Últimas $stockQty unid." : 'Disponible') : 'Agotado' ?>
                </p>
            </div>
            <button
                type="button"
                data-add-to-cart
                data-product="<?= e($cartPayload ?: '{}') ?>"
                aria-label="Agregar <?= e($p['name']) ?> al carrito"
                <?= $inStock ? '' : 'disabled' ?>
                class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-full px-3.5 text-xs font-semibold transition-all duration-200 <?= $inStock ? 'bg-primary text-white shadow-soft hover:-translate-y-0.5 hover:bg-caramel-600 active:scale-95' : 'cursor-not-allowed bg-sand text-espresso-400' ?>"
            >
                <span data-add-icon class="inline-flex items-center gap-1"><?= icon('plus', 'h-3.5 w-3.5') ?><span><?= $inStock ? 'Agregar' : 'Agotado' ?></span></span>
                <span data-added-icon class="hidden inline-flex items-center gap-1"><?= icon('check', 'h-3.5 w-3.5') ?><span>Listo</span></span>
            </button>
        </div>
    </div>
</article>
