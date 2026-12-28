<?php
/** @var array|null $aboutBanner */
/** @var array $hours */
$aboutImg = setting('about_image') !== ''
    ? upload_path(setting('about_image'))
    : (!empty($aboutBanner['bg_image']) ? upload_path((string) $aboutBanner['bg_image']) : '');
$storyParagraphs = array_filter(array_map('trim', explode("\n", setting('about_story', ''))));
?>
<section class="bg-espresso-950 py-14 text-white">
    <div class="container-x">
        <span class="badge-dark"><?= e(setting('about_badge', 'Nuestra historia')) ?></span>
        <h1 class="mt-3 font-display text-4xl font-semibold sm:text-5xl"><?= e(setting('about_title', setting('brand_name'))) ?></h1>
        <p class="mt-2 max-w-2xl text-sm text-espresso-200 sm:text-base"><?= e(setting('site_description')) ?></p>
    </div>
</section>

<section class="container-x py-14 sm:py-20">
    <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-14">
        <div class="overflow-hidden rounded-4xl border border-sand bg-latte shadow-warm aspect-[4/3]">
            <?php if ($aboutImg !== ''): ?>
                <img src="<?= e($aboutImg) ?>" alt="<?= e(setting('brand_name')) ?>" class="h-full w-full object-cover">
            <?php else: ?>
                <div class="flex h-full w-full items-center justify-center text-espresso-400"><?= icon('coffee', 'h-20 w-20') ?></div>
            <?php endif; ?>
        </div>
        <div class="space-y-4">
            <?php foreach ($storyParagraphs as $para): ?>
                <p class="text-base leading-relaxed text-espresso-700"><?= e($para) ?></p>
            <?php endforeach; ?>
            <div class="pt-4 flex flex-wrap gap-3">
                <a href="<?= url('/menu') ?>" class="btn-primary">Explorar la carta</a>
                <a href="<?= url('/reservas') ?>" class="btn-outline">Reservar una mesa</a>
            </div>
        </div>
    </div>

    <div class="mt-16 grid gap-6 md:grid-cols-2">
        <div class="card p-8">
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-latte text-caramel-700"><?= icon('heart', 'h-6 w-6') ?></span>
            <h2 class="mt-5 font-display text-2xl font-semibold text-espresso-950">Nuestra filosofía</h2>
            <p class="mt-3 text-sm leading-relaxed text-espresso-700"><?= e(setting('about_philosophy')) ?></p>
        </div>
        <div class="card p-8">
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-latte text-caramel-700"><?= icon('sparkles', 'h-6 w-6') ?></span>
            <h2 class="mt-5 font-display text-2xl font-semibold text-espresso-950">El ambiente</h2>
            <p class="mt-3 text-sm leading-relaxed text-espresso-700"><?= e(setting('about_atmosphere')) ?></p>
        </div>
    </div>

    <div class="mt-16 card p-8 sm:p-10">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-2xl font-semibold text-espresso-950">Te esperamos</h2>
                <p class="mt-1 text-sm text-espresso-600"><?= e(setting('contact_address')) ?></p>
            </div>
            <a href="<?= url('/contacto') ?>" class="btn-soft">Ver contacto y mapa</a>
        </div>
        <div class="mt-6 grid gap-2 text-sm text-espresso-700 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($hours as $h): ?>
                <div class="rounded-xl border border-sand bg-cream px-4 py-3 flex justify-between gap-2">
                    <span class="font-semibold"><?= e($h['day_name']) ?></span>
                    <span><?= (int) $h['is_closed'] === 1 ? 'Cerrado' : e($h['open_time'] . '–' . $h['close_time']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
