<?php /** @var array $promotions */ ?>
<section class="bg-espresso-950 py-14 text-white">
    <div class="container-x">
        <span class="badge-dark">Especiales del día</span>
        <h1 class="mt-3 font-display text-4xl font-semibold sm:text-5xl">Promociones y Combos</h1>
        <p class="mt-2 max-w-xl text-sm text-espresso-200 sm:text-base">Aprovecha nuestros combos y códigos de descuento vigentes en pedidos web y en salón.</p>
    </div>
</section>

<section class="container-x py-12 sm:py-16">
    <?php if (empty($promotions)): ?>
        <div class="card p-12 text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-latte text-caramel-700"><?= icon('tag', 'h-7 w-7') ?></span>
            <h2 class="mt-4 font-display text-2xl font-semibold text-espresso-900">Por ahora no hay promociones activas</h2>
            <p class="mt-2 text-sm text-espresso-600">Vuelve pronto o revisa nuestro menú completo.</p>
            <a href="<?= url('/menu') ?>" class="btn-primary mt-6">Explorar menú</a>
        </div>
    <?php else: ?>
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($promotions as $promo): ?>
                <article class="card flex flex-col overflow-hidden">
                    <?php if (!empty($promo['image'])): ?>
                        <div class="aspect-[16/10] w-full overflow-hidden bg-latte">
                            <img src="<?= e(upload_path((string) $promo['image'])) ?>" alt="<?= e($promo['title']) ?>" class="h-full w-full object-cover">
                        </div>
                    <?php endif; ?>
                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="rounded-full bg-caramel-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-caramel-800">
                                <?= $promo['promo_type'] === 'percentage'
                                    ? e((float) $promo['discount_value'] . '% de descuento')
                                    : ($promo['promo_type'] === 'fixed'
                                        ? e(money((float) $promo['discount_value'], true) . ' menos')
                                        : 'Combo especial') ?>
                            </span>
                            <?php if (!empty($promo['combo_price'])): ?>
                                <span class="font-display text-xl font-bold text-primary"><?= e(money((float) $promo['combo_price'], true)) ?></span>
                            <?php endif; ?>
                        </div>
                        <h2 class="mt-3 font-display text-2xl font-semibold text-espresso-950"><?= e($promo['title']) ?></h2>
                        <p class="mt-2 text-sm leading-relaxed text-espresso-600"><?= e($promo['description']) ?></p>

                        <?php if (!empty($promo['items'])): ?>
                            <div class="mt-4 rounded-2xl border border-sand bg-cream p-4">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-caramel-700">Incluye</p>
                                <ul class="mt-2 space-y-1.5 text-sm text-espresso-800">
                                    <?php foreach ($promo['items'] as $item): ?>
                                        <li class="flex items-center justify-between gap-2">
                                            <a href="<?= url('/menu/' . (int) $item['id']) ?>" class="hover:text-caramel-700 hover:underline">
                                                <?= (int) $item['quantity'] ?>× <?= e($item['name']) ?>
                                            </a>
                                            <span class="text-xs text-espresso-500"><?= e(money((float) $item['price'], true)) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($promo['starts_at']) || !empty($promo['ends_at'])): ?>
                            <p class="mt-3 text-xs text-espresso-500">
                                Vigencia:
                                <?= !empty($promo['starts_at']) ? e(format_date_es($promo['starts_at'], false)) : 'Hoy' ?>
                                –
                                <?= !empty($promo['ends_at']) ? e(format_date_es($promo['ends_at'], false)) : 'Sin fecha límite' ?>
                            </p>
                        <?php endif; ?>

                        <div class="mt-auto pt-5 flex flex-wrap items-center justify-between gap-2">
                            <?php if (!empty($promo['code'])): ?>
                                <button type="button" data-copy-code="<?= e($promo['code']) ?>" class="inline-flex items-center gap-1.5 rounded-full border border-dashed border-caramel-400 bg-cream px-4 py-2 text-xs font-bold tracking-wider text-espresso-900 hover:bg-latte">
                                    <?= icon('copy', 'h-3.5 w-3.5 text-caramel-600') ?>
                                    <span>Código: <?= e($promo['code']) ?></span>
                                </button>
                            <?php endif; ?>
                            <a href="<?= url('/menu') ?>" class="btn-primary py-2.5 text-xs">Ir al menú</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
