<?php
/** @var array $hours */
$mapUrl = safe_embed_url(setting('map_embed_url', ''));
$address = trim(setting('contact_address', ''));
$phone = trim(setting('contact_phone', ''));
$email = trim(setting('contact_email', ''));
$wa = trim(setting('whatsapp_number', ''));
$ig = trim(setting('instagram_url', ''));
$fb = trim(setting('facebook_url', ''));
$tk = trim(setting('tiktok_url', ''));
?>
<section class="bg-espresso-950 py-14 text-white">
    <div class="container-x">
        <span class="badge-dark">Contacto</span>
        <h1 class="mt-3 font-display text-4xl font-semibold sm:text-5xl">Ven a tomar un café</h1>
        <p class="mt-2 max-w-xl text-sm text-espresso-200 sm:text-base">Estamos felices de atenderte, responder tus consultas o recibir pedidos especiales.</p>
    </div>
</section>

<section class="container-x py-12 sm:py-16">
    <div class="grid gap-6 <?= $address !== '' ? 'lg:grid-cols-3' : 'lg:grid-cols-2' ?>">
        <?php if ($address !== ''): ?>
            <div class="card p-7">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-latte text-caramel-700"><?= icon('pin', 'h-5 w-5') ?></span>
                <h2 class="mt-4 font-display text-xl font-semibold text-espresso-950">Dirección</h2>
                <p class="mt-2 text-sm text-espresso-700"><?= e($address) ?></p>
            </div>
        <?php endif; ?>
        <div class="card p-7">
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-latte text-caramel-700"><?= icon('phone', 'h-5 w-5') ?></span>
            <h2 class="mt-4 font-display text-xl font-semibold text-espresso-950">Teléfono y WhatsApp</h2>
            <?php if ($phone !== ''): ?>
                <p class="mt-2 text-sm text-espresso-700"><a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>" class="hover:text-caramel-700 hover:underline"><?= e($phone) ?></a></p>
            <?php endif; ?>
            <?php if ($wa !== ''): ?>
                <a href="<?= e(whatsapp_link(setting('whatsapp_greeting'))) ?>" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 rounded-full bg-[#25d366] px-4 py-2 text-xs font-semibold text-white hover:bg-[#1ebe5a]">
                    <?= icon('whatsapp', 'h-4 w-4') ?><span>Abrir WhatsApp</span>
                </a>
            <?php endif; ?>
        </div>
        <div class="card p-7">
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-latte text-caramel-700"><?= icon('mail', 'h-5 w-5') ?></span>
            <h2 class="mt-4 font-display text-xl font-semibold text-espresso-950"><?= ($ig || $fb || $tk) ? 'Correo y redes' : 'Correo electrónico' ?></h2>
            <?php if ($email !== ''): ?>
                <p class="mt-2 text-sm text-espresso-700">
                    <a href="mailto:<?= e($email) ?>" class="hover:text-caramel-700 hover:underline"><?= e($email) ?></a>
                </p>
            <?php endif; ?>
            <?php if ($ig || $fb || $tk): ?>
                <div class="mt-4 flex flex-wrap gap-2">
                    <?php if ($ig): ?>
                        <a href="<?= e($ig) ?>" target="_blank" rel="noopener" class="rounded-full border border-sand px-3 py-1.5 text-xs font-semibold text-espresso-800 hover:bg-latte">Instagram</a>
                    <?php endif; ?>
                    <?php if ($fb): ?>
                        <a href="<?= e($fb) ?>" target="_blank" rel="noopener" class="rounded-full border border-sand px-3 py-1.5 text-xs font-semibold text-espresso-800 hover:bg-latte">Facebook</a>
                    <?php endif; ?>
                    <?php if ($tk): ?>
                        <a href="<?= e($tk) ?>" target="_blank" rel="noopener" class="rounded-full border border-sand px-3 py-1.5 text-xs font-semibold text-espresso-800 hover:bg-latte">TikTok</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_1.4fr]">
        <div class="card p-7 sm:p-8">
            <h2 class="font-display text-2xl font-semibold text-espresso-950">Horarios de atención</h2>
            <ul class="mt-5 divide-y divide-sand text-sm">
                <?php foreach ($hours as $h): ?>
                    <li class="flex items-center justify-between py-3">
                        <span class="font-medium text-espresso-900"><?= e($h['day_name']) ?></span>
                        <span class="<?= (int) $h['is_closed'] === 1 ? 'text-espresso-400' : 'font-semibold text-espresso-800' ?>">
                            <?= (int) $h['is_closed'] === 1 ? 'Cerrado' : e($h['open_time'] . ' – ' . $h['close_time']) ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="card overflow-hidden min-h-[320px] flex items-center justify-center bg-latte/60">
            <?php if ($mapUrl !== ''): ?>
                <iframe src="<?= e($mapUrl) ?>" class="h-full min-h-[340px] w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Mapa de ubicación"></iframe>
            <?php else: ?>
                <div class="p-10 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-white text-caramel-700 shadow-sm"><?= icon('coffee', 'h-7 w-7') ?></span>
                    <h3 class="mt-4 font-display text-2xl font-semibold text-espresso-900"><?= e(setting('brand_name')) ?></h3>
                    <p class="mt-2 max-w-sm mx-auto text-sm text-espresso-600">Escríbenos por WhatsApp o reserva tu mesa en línea.</p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="<?= url('/reservas') ?>" class="btn-primary">Reservar mesa</a>
                        <?php if ($wa !== ''): ?>
                            <a href="<?= e(whatsapp_link(setting('whatsapp_greeting'))) ?>" target="_blank" rel="noopener" class="btn bg-[#25d366] text-white hover:bg-[#1ebe5a]">
                                <?= icon('whatsapp', 'h-4 w-4') ?><span>WhatsApp</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
