<?php
$appName = setting('brand_name', config('app.name'));
$tagline = setting('site_tagline', 'Café de especialidad');
$brandLogo = trim(setting('brand_logo', ''));
$phone = setting('contact_phone');
$email = setting('contact_email');
$address = setting('contact_address');
$wa = setting('whatsapp_number');
$instagram = setting('instagram_url');
$facebook = setting('facebook_url');
$tiktok = setting('tiktok_url');
$hours = business_hours_all();
$year = date('Y');
?>
<footer class="mt-20 bg-espresso-950 text-espresso-200">
    <div class="container-x grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-[1.35fr_0.9fr_1fr_1.1fr]">
        <div>
            <a href="<?= url('/') ?>" class="inline-flex items-center gap-3">
                <?php if ($brandLogo !== ''): ?>
                    <img src="<?= e(upload_path($brandLogo)) ?>" alt="<?= e($appName) ?>" class="h-12 w-12 rounded-full border border-white/15 object-cover">
                <?php else: ?>
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-caramel-500 text-white">
                        <?= icon('coffee', 'h-6 w-6') ?>
                    </span>
                <?php endif; ?>
                <div>
                    <span class="block font-display text-2xl font-bold text-white"><?= e($appName) ?></span>
                    <span class="block text-[10px] font-bold uppercase tracking-[0.18em] text-caramel-300"><?= e($tagline) ?></span>
                </div>
            </a>
            <p class="mt-4 max-w-sm text-sm leading-relaxed text-espresso-300"><?= e(setting('footer_about')) ?></p>
            <?php $note = trim(setting('footer_note')); if ($note !== ''): ?>
                <p class="mt-2 max-w-sm text-xs text-espresso-400"><?= e($note) ?></p>
            <?php endif; ?>
            <div class="mt-5 flex flex-wrap gap-2.5">
                <?php if ($instagram): ?>
                    <a href="<?= e($instagram) ?>" target="_blank" rel="noopener" aria-label="Instagram" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 text-white transition hover:bg-caramel-500"><?= icon('instagram', 'h-4 w-4') ?></a>
                <?php endif; ?>
                <?php if ($facebook): ?>
                    <a href="<?= e($facebook) ?>" target="_blank" rel="noopener" aria-label="Facebook" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 text-white transition hover:bg-caramel-500"><?= icon('facebook', 'h-4 w-4') ?></a>
                <?php endif; ?>
                <?php if ($tiktok): ?>
                    <a href="<?= e($tiktok) ?>" target="_blank" rel="noopener" aria-label="TikTok" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 text-white transition hover:bg-caramel-500"><?= icon('tiktok', 'h-4 w-4') ?></a>
                <?php endif; ?>
                <?php if ($wa): ?>
                    <a href="<?= e(whatsapp_link(setting('whatsapp_greeting'))) ?>" target="_blank" rel="noopener" aria-label="WhatsApp" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 text-white transition hover:bg-[#25d366]"><?= icon('whatsapp', 'h-4 w-4') ?></a>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <h4 class="font-display text-base font-semibold text-white">Navegación</h4>
            <ul class="mt-4 space-y-2.5 text-sm text-espresso-300">
                <li><a href="<?= url('/') ?>" class="hover:text-caramel-300 transition">Inicio</a></li>
                <li><a href="<?= url('/menu') ?>" class="hover:text-caramel-300 transition">Menú completo</a></li>
                <li><a href="<?= url('/promociones') ?>" class="hover:text-caramel-300 transition">Promociones</a></li>
                <li><a href="<?= url('/nosotros') ?>" class="hover:text-caramel-300 transition">Nosotros</a></li>
                <li><a href="<?= url('/reservas') ?>" class="hover:text-caramel-300 transition">Reservar mesa</a></li>
                <li><a href="<?= url('/contacto') ?>" class="hover:text-caramel-300 transition">Contacto</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-display text-base font-semibold text-white">Contacto</h4>
            <ul class="mt-4 space-y-3 text-sm text-espresso-300">
                <?php if ($address): ?>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 text-caramel-400"><?= icon('pin', 'h-4 w-4') ?></span>
                        <span><?= e($address) ?></span>
                    </li>
                <?php endif; ?>
                <?php if ($phone): ?>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 text-caramel-400"><?= icon('phone', 'h-4 w-4') ?></span>
                        <a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>" class="hover:text-white"><?= e($phone) ?></a>
                    </li>
                <?php endif; ?>
                <?php if ($email): ?>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 text-caramel-400"><?= icon('mail', 'h-4 w-4') ?></span>
                        <a href="mailto:<?= e($email) ?>" class="hover:text-white"><?= e($email) ?></a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>

        <div>
            <h4 class="font-display text-base font-semibold text-white">Horarios</h4>
            <ul class="mt-4 space-y-1.5 text-xs text-espresso-300">
                <?php foreach ($hours as $h): ?>
                    <li class="flex items-center justify-between gap-2">
                        <span><?= e($h['day_name']) ?></span>
                        <span class="font-medium <?= (int) $h['is_closed'] === 1 ? 'text-espresso-500' : 'text-espresso-100' ?>">
                            <?= (int) $h['is_closed'] === 1 ? 'Cerrado' : e($h['open_time'] . ' – ' . $h['close_time']) ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-x flex flex-col items-center justify-between gap-2 py-5 text-xs text-espresso-400 sm:flex-row">
            <p>&copy; <?= e($year) ?> <?= e($appName) ?>. Todos los derechos reservados.</p>
            <p><?= e($tagline) ?></p>
        </div>
    </div>
</footer>
