<?php
/** @var array $settings */
/** @var array $paymentMethods */
$s = static fn (string $k, string $def = ''): string => (string) ($settings[$k] ?? $def);
?>
<form method="post" action="<?= url('/admin/settings') ?>" enctype="multipart/form-data" class="max-w-4xl space-y-6">
    <?= csrf_field() ?>

    <!-- Identidad -->
    <div class="admin-card p-6 space-y-4">
        <h2 class="font-display text-xl font-semibold text-espresso-950">Identidad de la cafetería</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="brand_name">Nombre de la cafetería</label>
                <input id="brand_name" name="brand_name" value="<?= e($s('brand_name', 'Cafetería Aroma')) ?>" class="field">
            </div>
            <div>
                <label class="label" for="site_tagline">Eslogan</label>
                <input id="site_tagline" name="site_tagline" value="<?= e($s('site_tagline')) ?>" class="field">
            </div>
        </div>
        <div>
            <label class="label" for="site_description">Descripción comercial</label>
            <textarea id="site_description" name="site_description" rows="2" class="field"><?= e($s('site_description')) ?></textarea>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="brand_logo">Logotipo</label>
                <input id="brand_logo" name="brand_logo" type="file" accept="image/*" data-preview-input="#logo-preview" class="field text-xs">
                <?php if ($s('brand_logo') !== ''): ?>
                    <img id="logo-preview" src="<?= e(upload_path($s('brand_logo'))) ?>" alt="" class="mt-3 h-16 w-16 rounded-full object-cover border border-sand">
                    <label class="mt-2 inline-flex items-center gap-2 text-xs text-red-700"><input type="checkbox" name="remove_brand_logo" value="1"> Quitar logotipo</label>
                <?php else: ?>
                    <img id="logo-preview" src="" alt="" class="mt-3 hidden h-16 w-16 rounded-full object-cover border border-sand">
                <?php endif; ?>
            </div>
            <div>
                <label class="label" for="qr_image">Código QR de pago (Yape / Plin)</label>
                <input id="qr_image" name="qr_image" type="file" accept="image/*" data-preview-input="#qr-preview" class="field text-xs">
                <?php if ($s('qr_image') !== ''): ?>
                    <img id="qr-preview" src="<?= e(upload_path($s('qr_image'))) ?>" alt="" class="mt-3 h-24 w-24 rounded-xl object-contain border border-sand bg-white p-1">
                    <label class="mt-2 inline-flex items-center gap-2 text-xs text-red-700"><input type="checkbox" name="remove_qr_image" value="1"> Quitar QR</label>
                <?php else: ?>
                    <img id="qr-preview" src="" alt="" class="mt-3 hidden h-24 w-24 rounded-xl object-contain border border-sand bg-white p-1">
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Colores y moneda -->
    <div class="admin-card p-6 space-y-4">
        <h2 class="font-display text-xl font-semibold text-espresso-950">Colores principales y moneda</h2>
        <div class="grid gap-4 sm:grid-cols-5">
            <div>
                <label class="label" for="color_primary">Primario</label>
                <input id="color_primary" name="color_primary" type="color" value="<?= e(safe_color($s('color_primary'), '#4a2c20')) ?>" class="h-11 w-full cursor-pointer rounded-xl border border-sand bg-white p-1">
            </div>
            <div>
                <label class="label" for="color_accent">Acento</label>
                <input id="color_accent" name="color_accent" type="color" value="<?= e(safe_color($s('color_accent'), '#b07142')) ?>" class="h-11 w-full cursor-pointer rounded-xl border border-sand bg-white p-1">
            </div>
            <div>
                <label class="label" for="color_bg">Fondo</label>
                <input id="color_bg" name="color_bg" type="color" value="<?= e(safe_color($s('color_bg'), '#faf6f1')) ?>" class="h-11 w-full cursor-pointer rounded-xl border border-sand bg-white p-1">
            </div>
            <div>
                <label class="label" for="color_surface">Tarjetas</label>
                <input id="color_surface" name="color_surface" type="color" value="<?= e(safe_color($s('color_surface'), '#ffffff')) ?>" class="h-11 w-full cursor-pointer rounded-xl border border-sand bg-white p-1">
            </div>
            <div>
                <label class="label" for="color_ink">Texto</label>
                <input id="color_ink" name="color_ink" type="color" value="<?= e(safe_color($s('color_ink'), '#241812')) ?>" class="h-11 w-full cursor-pointer rounded-xl border border-sand bg-white p-1">
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 pt-2">
            <div>
                <label class="label" for="currency_symbol">Símbolo de moneda</label>
                <input id="currency_symbol" name="currency_symbol" value="<?= e($s('currency_symbol', 'Bs')) ?>" class="field" placeholder="Bs">
            </div>
            <div>
                <label class="label" for="currency_code">Código de moneda</label>
                <input id="currency_code" name="currency_code" value="<?= e($s('currency_code', 'BOB')) ?>" class="field" placeholder="BOB">
            </div>
        </div>
    </div>

    <!-- Contacto y redes -->
    <div class="admin-card p-6 space-y-4">
        <h2 class="font-display text-xl font-semibold text-espresso-950">Contacto, WhatsApp y redes sociales</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="contact_address">Dirección</label>
                <input id="contact_address" name="contact_address" value="<?= e($s('contact_address')) ?>" class="field">
            </div>
            <div>
                <label class="label" for="contact_email">Correo electrónico</label>
                <input id="contact_email" name="contact_email" type="email" value="<?= e($s('contact_email')) ?>" class="field">
            </div>
            <div>
                <label class="label" for="contact_phone">Teléfono</label>
                <input id="contact_phone" name="contact_phone" value="<?= e($s('contact_phone')) ?>" class="field">
            </div>
            <div>
                <label class="label" for="whatsapp_number">WhatsApp (solo dígitos con código país)</label>
                <input id="whatsapp_number" name="whatsapp_number" value="<?= e($s('whatsapp_number')) ?>" class="field" placeholder="59164866872">
            </div>
            <div>
                <label class="label" for="instagram_url">Instagram URL</label>
                <input id="instagram_url" name="instagram_url" value="<?= e($s('instagram_url')) ?>" class="field">
            </div>
            <div>
                <label class="label" for="facebook_url">Facebook URL</label>
                <input id="facebook_url" name="facebook_url" value="<?= e($s('facebook_url')) ?>" class="field">
            </div>
            <div>
                <label class="label" for="tiktok_url">TikTok URL</label>
                <input id="tiktok_url" name="tiktok_url" value="<?= e($s('tiktok_url')) ?>" class="field">
            </div>
            <div>
                <label class="label" for="whatsapp_greeting">Mensaje inicial de WhatsApp</label>
                <input id="whatsapp_greeting" name="whatsapp_greeting" value="<?= e($s('whatsapp_greeting')) ?>" class="field">
            </div>
        </div>
        <div>
            <label class="label" for="map_embed_url">URL de mapa embebido (Google Maps / OpenStreetMap, opcional)</label>
            <input id="map_embed_url" name="map_embed_url" value="<?= e($s('map_embed_url')) ?>" class="field" placeholder="https://www.google.com/maps/embed?...">
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="footer_about">Texto principal del footer</label>
                <textarea id="footer_about" name="footer_about" rows="2" class="field"><?= e($s('footer_about')) ?></textarea>
            </div>
            <div>
                <label class="label" for="footer_note">Nota secundaria del footer</label>
                <textarea id="footer_note" name="footer_note" rows="2" class="field"><?= e($s('footer_note')) ?></textarea>
            </div>
        </div>
    </div>

    <!-- Métodos de pago -->
    <div class="admin-card p-6 space-y-4">
        <h2 class="font-display text-xl font-semibold text-espresso-950">Métodos de pago habilitados</h2>
        <p class="text-xs text-espresso-500">Activa o personaliza los métodos de pago disponibles en el checkout. (No se simulan pagos digitales automáticos.)</p>
        <div class="space-y-3">
            <?php foreach ($paymentMethods as $idx => $pm): ?>
                <div class="grid items-center gap-3 rounded-2xl border border-sand bg-cream p-4 sm:grid-cols-[auto_180px_1fr]">
                    <input type="hidden" name="payment_methods[<?= $idx ?>][key]" value="<?= e($pm['key']) ?>">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold">
                        <input type="checkbox" name="payment_methods[<?= $idx ?>][enabled]" value="1" <?= !empty($pm['enabled']) ? 'checked' : '' ?> class="h-4 w-4 accent-espresso-800">
                    </label>
                    <input name="payment_methods[<?= $idx ?>][label]" value="<?= e($pm['label']) ?>" class="field py-2 text-xs font-semibold" placeholder="Nombre">
                    <input name="payment_methods[<?= $idx ?>][instructions]" value="<?= e($pm['instructions'] ?? '') ?>" class="field py-2 text-xs" placeholder="Instrucciones para el cliente">
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Sección Nosotros -->
    <div class="admin-card p-6 space-y-4">
        <h2 class="font-display text-xl font-semibold text-espresso-950">Contenido de la sección "Nosotros"</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="about_badge">Etiqueta superior</label>
                <input id="about_badge" name="about_badge" value="<?= e($s('about_badge')) ?>" class="field">
            </div>
            <div>
                <label class="label" for="about_title">Título</label>
                <input id="about_title" name="about_title" value="<?= e($s('about_title')) ?>" class="field">
            </div>
        </div>
        <div>
            <label class="label" for="about_story">Historia (separa párrafos con salto de línea)</label>
            <textarea id="about_story" name="about_story" rows="4" class="field"><?= e($s('about_story')) ?></textarea>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="about_philosophy">Filosofía</label>
                <textarea id="about_philosophy" name="about_philosophy" rows="3" class="field"><?= e($s('about_philosophy')) ?></textarea>
            </div>
            <div>
                <label class="label" for="about_atmosphere">Ambiente</label>
                <textarea id="about_atmosphere" name="about_atmosphere" rows="3" class="field"><?= e($s('about_atmosphere')) ?></textarea>
            </div>
        </div>
        <div>
            <label class="label" for="about_image">Fotografía de Nosotros</label>
            <input id="about_image" name="about_image" type="file" accept="image/*" data-preview-input="#about-img-preview" class="field text-xs">
            <?php if ($s('about_image') !== ''): ?>
                <img id="about-img-preview" src="<?= e(upload_path($s('about_image'))) ?>" alt="" class="mt-3 h-32 w-56 rounded-xl object-cover border border-sand">
            <?php else: ?>
                <img id="about-img-preview" src="" alt="" class="mt-3 hidden h-32 w-56 rounded-xl object-cover border border-sand">
            <?php endif; ?>
        </div>
        <div>
            <label class="label" for="reservation_notice">Aviso en el formulario de reservas</label>
            <input id="reservation_notice" name="reservation_notice" value="<?= e($s('reservation_notice')) ?>" class="field">
        </div>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="btn-primary px-8">Guardar toda la configuración</button>
        <a href="<?= url('/admin/hours') ?>" class="btn-soft">Ir a gestión de horarios</a>
    </div>
</form>
