<?php
/** @var array|null $hero */
/** @var array|null $aboutBanner */
/** @var array $categories */
/** @var array $featuredProducts */
/** @var array $promotions */
/** @var array $hours */

$heroImg = !empty($hero['bg_image']) ? upload_path((string) $hero['bg_image']) : '';
$aboutImg = !empty($aboutBanner['bg_image'])
    ? upload_path((string) $aboutBanner['bg_image'])
    : (setting('about_image') !== '' ? upload_path(setting('about_image')) : '');
$mapUrl = safe_embed_url(setting('map_embed_url', ''));
$contactAddress = trim(setting('contact_address', ''));
$contactPhone = trim(setting('contact_phone', ''));
$contactEmail = trim(setting('contact_email', ''));
$whatsappNumber = trim(setting('whatsapp_number', ''));
?>

<!-- HERO PRINCIPAL -->
<section class="relative overflow-hidden bg-espresso-950 text-white">
    <?php if ($heroImg !== ''): ?>
        <img src="<?= e($heroImg) ?>" alt="<?= e($hero['title'] ?? setting('brand_name')) ?>" class="absolute inset-0 h-full w-full object-cover opacity-55">
    <?php endif; ?>
    <div class="absolute inset-0 bg-gradient-to-r from-espresso-950/90 via-espresso-950/65 to-espresso-950/25"></div>

    <div class="container-x relative py-20 sm:py-28 lg:py-36">
        <div class="max-w-2xl">
            <span class="badge-dark"><?= e($hero['subtitle'] ?? setting('site_tagline')) ?></span>
            <h1 class="mt-6 font-display text-4xl font-semibold leading-[1.08] text-white sm:text-5xl lg:text-6xl">
                <?= e($hero['title'] ?? setting('brand_name')) ?>
            </h1>
            <p class="mt-5 max-w-xl text-base leading-relaxed text-espresso-100/90 sm:text-lg">
                <?= e($hero['description'] ?? setting('site_description')) ?>
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="<?= e(url($hero['button1_url'] ?? '/menu')) ?>" class="btn-accent px-7 py-3.5">
                    <?= e($hero['button1_title'] ?? 'Ver menú') ?> <?= icon('arrow-right', 'h-4 w-4') ?>
                </a>
                <a href="<?= e(url($hero['button2_url'] ?? '/checkout')) ?>" class="btn-ghost-light px-7 py-3.5">
                    <?= e($hero['button2_title'] ?? 'Realizar pedido') ?>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CATEGORÍAS — CARRUSEL INFINITO AUTOMÁTICO -->
<?php if (!empty($categories)): ?>
<section class="py-16 sm:py-20 overflow-x-clip" data-reveal data-infinite-carousel data-speed="26" data-direction="left">
    <div class="container-x">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="badge"><span class="carousel-live-dot" aria-hidden="true"></span>Nuestra carta</span>
                <h2 class="mt-3 font-display text-3xl font-semibold text-espresso-950 sm:text-4xl">Explora por categoría</h2>
                <p class="mt-1.5 text-sm text-espresso-600">Desliza o pasa el cursor para pausar y elegir tu favorita.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="<?= url('/menu') ?>" class="inline-flex items-center gap-1.5 text-sm font-semibold text-caramel-700 hover:underline">
                    Ver menú completo <?= icon('arrow-right', 'h-4 w-4') ?>
                </a>
                <div class="flex items-center gap-2">
                    <button type="button" data-carousel-prev aria-label="Categoría anterior" class="carousel-arrow">
                        <?= icon('arrow-left', 'h-4 w-4') ?>
                    </button>
                    <button type="button" data-carousel-next aria-label="Siguiente categoría" class="carousel-arrow">
                        <?= icon('arrow-right', 'h-4 w-4') ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container-x mt-7">
        <div
            data-carousel-viewport
            tabindex="0"
            role="region"
            aria-label="Carrusel automático de categorías de productos"
            class="infinite-carousel-viewport"
        >
            <div data-carousel-track class="infinite-carousel-track">
                <?php foreach ($categories as $cat): ?>
                    <div class="carousel-slide-cat">
                        <a
                            href="<?= url('/menu?categoria=' . rawurlencode((string) $cat['slug'])) ?>"
                            class="group relative block overflow-hidden rounded-3xl border border-sand bg-espresso-900 shadow-card aspect-[4/3] transition-all duration-300 hover:-translate-y-1 hover:border-caramel-400 hover:shadow-warm"
                            draggable="false"
                        >
                            <?php if (!empty($cat['image'])): ?>
                                <img
                                    src="<?= e(upload_path((string) $cat['image'])) ?>"
                                    alt="<?= e($cat['name']) ?>"
                                    loading="lazy"
                                    draggable="false"
                                    class="h-full w-full object-cover opacity-85 transition duration-500 group-hover:scale-105 group-hover:opacity-95"
                                >
                            <?php else: ?>
                                <div class="h-full w-full bg-gradient-to-br from-espresso-800 to-espresso-950"></div>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-gradient-to-t from-espresso-950/90 via-espresso-950/35 to-espresso-950/10"></div>
                            <div class="absolute inset-x-0 bottom-0 p-5">
                                <h3 class="font-display text-xl font-semibold text-white leading-tight"><?= e($cat['name']) ?></h3>
                                <p class="mt-1 inline-flex items-center gap-1.5 text-xs font-medium text-espresso-200">
                                    <span><?= (int) $cat['products_count'] ?> producto<?= (int) $cat['products_count'] === 1 ? '' : 's' ?></span>
                                    <span class="transition-transform duration-200 group-hover:translate-x-0.5">→</span>
                                </p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- PRODUCTOS DESTACADOS — CARRUSEL INFINITO AUTOMÁTICO -->
<section class="bg-latte/70 py-16 sm:py-20 overflow-x-clip" data-reveal data-infinite-carousel data-speed="30" data-direction="right">
    <div class="container-x">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="badge"><span class="carousel-live-dot" aria-hidden="true"></span>Favoritos</span>
                <h2 class="mt-3 font-display text-3xl font-semibold text-espresso-950 sm:text-4xl">Productos destacados</h2>
                <p class="mt-2 max-w-xl text-sm text-espresso-600">Preparados al momento con granos de origen y repostería horneada cada mañana.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="<?= url('/menu') ?>" class="btn-outline py-2.5 px-5 text-xs sm:text-sm">Ver toda la carta</a>
                <div class="flex items-center gap-2">
                    <button type="button" data-carousel-prev aria-label="Producto anterior" class="carousel-arrow">
                        <?= icon('arrow-left', 'h-4 w-4') ?>
                    </button>
                    <button type="button" data-carousel-next aria-label="Siguiente producto" class="carousel-arrow">
                        <?= icon('arrow-right', 'h-4 w-4') ?>
                    </button>
                </div>
            </div>
        </div>

        <?php if (empty($featuredProducts)): ?>
            <p class="mt-8 rounded-2xl border border-sand bg-white p-8 text-center text-sm text-espresso-600">Aún no hay productos activos en el menú.</p>
        <?php else: ?>
            <div
                data-carousel-viewport
                tabindex="0"
                role="region"
                aria-label="Carrusel automático de productos destacados"
                class="infinite-carousel-viewport mt-7"
            >
                <div data-carousel-track class="infinite-carousel-track">
                    <?php foreach ($featuredProducts as $product): ?>
                        <div class="carousel-slide-prod">
                            <?php render_partial('partials/product-card', ['product' => $product]); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- PROMOCIONES Y COMBOS -->
<?php if (!empty($promotions)): ?>
<section class="container-x py-16 sm:py-20" data-reveal>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <span class="badge">Especiales</span>
            <h2 class="mt-3 font-display text-3xl font-semibold text-espresso-950 sm:text-4xl">Promociones y combos</h2>
        </div>
        <a href="<?= url('/promociones') ?>" class="inline-flex items-center gap-1.5 text-sm font-semibold text-caramel-700 hover:underline">
            Ver todas <?= icon('arrow-right', 'h-4 w-4') ?>
        </a>
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($promotions as $promo): ?>
            <article class="card-hover flex flex-col overflow-hidden">
                <?php if (!empty($promo['image'])): ?>
                    <div class="aspect-[16/10] w-full overflow-hidden bg-latte">
                        <img src="<?= e(upload_path((string) $promo['image'])) ?>" alt="<?= e($promo['title']) ?>" loading="lazy" class="h-full w-full object-cover">
                    </div>
                <?php endif; ?>
                <div class="flex flex-1 flex-col p-6">
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-full bg-caramel-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-caramel-800">
                            <?= $promo['promo_type'] === 'percentage' ? e((float) $promo['discount_value'] . '% DCTO') : ($promo['promo_type'] === 'combo' ? 'Combo' : 'Descuento') ?>
                        </span>
                        <?php if (!empty($promo['combo_price'])): ?>
                            <span class="font-display text-lg font-bold text-espresso-900"><?= e(money((float) $promo['combo_price'], true)) ?></span>
                        <?php endif; ?>
                    </div>
                    <h3 class="mt-3 font-display text-xl font-semibold text-espresso-950"><?= e($promo['title']) ?></h3>
                    <p class="mt-2 text-sm leading-relaxed text-espresso-600"><?= e($promo['description']) ?></p>
                    <div class="mt-auto pt-5 flex items-center justify-between gap-2">
                        <?php if (!empty($promo['code'])): ?>
                            <button type="button" data-copy-code="<?= e($promo['code']) ?>" class="inline-flex items-center gap-1.5 rounded-full border border-dashed border-caramel-400 bg-cream px-3.5 py-1.5 text-xs font-bold tracking-wider text-espresso-900 hover:bg-latte">
                                <?= icon('copy', 'h-3.5 w-3.5 text-caramel-600') ?>
                                <span><?= e($promo['code']) ?></span>
                            </button>
                        <?php else: ?>
                            <span></span>
                        <?php endif; ?>
                        <a href="<?= url('/promociones') ?>" class="text-xs font-semibold text-caramel-700 hover:underline">Ver detalle →</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- NOSOTROS / HISTORIA -->
<section class="bg-espresso-900 text-cream py-16 sm:py-24" data-reveal>
    <div class="container-x grid items-center gap-10 lg:grid-cols-2 lg:gap-14">
        <div class="overflow-hidden rounded-4xl bg-espresso-800 shadow-warm aspect-[4/3]">
            <?php if ($aboutImg !== ''): ?>
                <img src="<?= e($aboutImg) ?>" alt="<?= e(setting('about_title')) ?>" loading="lazy" class="h-full w-full object-cover">
            <?php endif; ?>
        </div>
        <div>
            <span class="badge-dark"><?= e(setting('about_badge', 'Nuestra historia')) ?></span>
            <h2 class="mt-4 font-display text-3xl font-semibold leading-tight text-white sm:text-4xl">
                <?= e($aboutBanner['title'] ?? setting('about_title')) ?>
            </h2>
            <p class="mt-4 text-base leading-relaxed text-espresso-100/85">
                <?= e($aboutBanner['description'] ?? setting('about_philosophy')) ?>
            </p>
            <p class="mt-3 text-sm leading-relaxed text-espresso-200/80">
                <?= e(setting('about_atmosphere')) ?>
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="<?= url('/nosotros') ?>" class="btn-light">Conoce nuestra historia</a>
                <a href="<?= url('/reservas') ?>" class="btn-ghost-light">Reservar una mesa</a>
            </div>
        </div>
    </div>
</section>

<!-- RESERVAS Y CONTACTO -->
<section id="reservas" class="container-x py-16 sm:py-20" data-reveal>
    <div class="grid gap-8 lg:grid-cols-2">
        <div class="card p-7 sm:p-9">
            <span class="badge">Reservas</span>
            <h2 class="mt-3 font-display text-3xl font-semibold text-espresso-950">Reserva tu mesa</h2>
            <p class="mt-2 text-sm text-espresso-600">Ideal para desayunos, reuniones tranquilas o celebraciones en buena compañía.</p>

            <form method="post" action="<?= url('/reservas') ?>" class="mt-6 space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="return_to" value="/#reservas">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="h-res-name">Nombre *</label>
                        <input id="h-res-name" name="customer_name" required class="field" placeholder="Tu nombre completo">
                    </div>
                    <div>
                        <label class="label" for="h-res-phone">Teléfono *</label>
                        <input id="h-res-phone" name="phone" required class="field" placeholder="+591 64866872">
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="label" for="h-res-date">Fecha *</label>
                        <input id="h-res-date" name="reservation_date" type="date" min="<?= date('Y-m-d') ?>" required class="field">
                    </div>
                    <div>
                        <label class="label" for="h-res-time">Hora *</label>
                        <input id="h-res-time" name="reservation_time" type="time" required class="field">
                    </div>
                    <div>
                        <label class="label" for="h-res-guests">Personas *</label>
                        <input id="h-res-guests" name="guests" type="number" min="1" max="30" value="2" required class="field">
                    </div>
                </div>
                <div>
                    <label class="label" for="h-res-notes">Observaciones</label>
                    <input id="h-res-notes" name="notes" class="field" placeholder="Mesa junto a la ventana, ocasión especial...">
                </div>
                <button type="submit" class="btn-primary w-full">Solicitar reserva</button>
            </form>
        </div>

        <div class="card flex flex-col justify-between p-7 sm:p-9">
            <div>
                <span class="badge">Contacto</span>
                <h2 class="mt-3 font-display text-3xl font-semibold text-espresso-950">Hablemos</h2>
                <ul class="mt-6 space-y-4 text-sm text-espresso-700">
                    <?php if ($contactAddress !== ''): ?>
                        <li class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-latte text-caramel-700"><?= icon('pin', 'h-5 w-5') ?></span>
                            <div>
                                <p class="font-semibold text-espresso-950">Dirección</p>
                                <p><?= e($contactAddress) ?></p>
                            </div>
                        </li>
                    <?php endif; ?>
                    <?php if ($contactPhone !== ''): ?>
                        <li class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-latte text-caramel-700"><?= icon('phone', 'h-5 w-5') ?></span>
                            <div>
                                <p class="font-semibold text-espresso-950">Teléfono</p>
                                <a href="tel:<?= e(preg_replace('/\s+/', '', $contactPhone)) ?>" class="hover:text-caramel-700 hover:underline"><?= e($contactPhone) ?></a>
                            </div>
                        </li>
                    <?php endif; ?>
                    <?php if ($contactEmail !== ''): ?>
                        <li class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-latte text-caramel-700"><?= icon('mail', 'h-5 w-5') ?></span>
                            <div>
                                <p class="font-semibold text-espresso-950">Correo</p>
                                <a href="mailto:<?= e($contactEmail) ?>" class="hover:text-caramel-700 hover:underline"><?= e($contactEmail) ?></a>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="mt-6 rounded-2xl border border-sand bg-cream p-4">
                    <p class="mb-2 text-xs font-bold uppercase tracking-wider text-caramel-700">Horarios de atención</p>
                    <div class="grid gap-1 text-xs text-espresso-700 sm:grid-cols-2">
                        <?php foreach ($hours as $h): ?>
                            <div class="flex justify-between gap-2">
                                <span class="font-medium"><?= e($h['day_name']) ?></span>
                                <span><?= (int) $h['is_closed'] === 1 ? 'Cerrado' : e($h['open_time'] . '–' . $h['close_time']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <?php if ($whatsappNumber !== ''): ?>
                    <a href="<?= e(whatsapp_link(setting('whatsapp_greeting'))) ?>" target="_blank" rel="noopener" class="btn bg-[#25d366] text-white hover:bg-[#1ebe5a]">
                        <?= icon('whatsapp', 'h-4 w-4') ?><span>Escríbenos por WhatsApp</span>
                    </a>
                <?php endif; ?>
                <a href="<?= url('/contacto') ?>" class="btn-soft">Más información</a>
            </div>
        </div>
    </div>

    <?php if ($mapUrl !== ''): ?>
        <div class="mt-8 overflow-hidden rounded-3xl border border-sand shadow-card">
            <iframe src="<?= e($mapUrl) ?>" class="h-80 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Ubicación de <?= e(setting('brand_name')) ?>"></iframe>
        </div>
    <?php endif; ?>
</section>
