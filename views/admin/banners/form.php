<?php
/** @var array|null $banner */
/** @var string $action */
$b = $banner ?? [];
?>
<form method="post" action="<?= url($action) ?>" enctype="multipart/form-data" class="max-w-3xl space-y-6">
    <?= csrf_field() ?>

    <div class="admin-card p-6 space-y-4">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="kind">Ubicación / tipo</label>
                <select id="kind" name="kind" class="field">
                    <option value="hero" <?= ($b['kind'] ?? 'hero') === 'hero' ? 'selected' : '' ?>>Hero principal (Inicio)</option>
                    <option value="about" <?= ($b['kind'] ?? '') === 'about' ? 'selected' : '' ?>>Sección Nosotros (Inicio)</option>
                    <option value="promo" <?= ($b['kind'] ?? '') === 'promo' ? 'selected' : '' ?>>Banner promocional</option>
                </select>
            </div>
            <div>
                <label class="label" for="sort">Orden de visualización</label>
                <input id="sort" name="sort" type="number" value="<?= (int) ($b['sort'] ?? 0) ?>" class="field">
            </div>
        </div>

        <div>
            <label class="label" for="subtitle">Subtítulo / etiqueta superior</label>
            <input id="subtitle" name="subtitle" value="<?= e($b['subtitle'] ?? '') ?>" class="field" placeholder="Ej. Café de especialidad recién tostado">
        </div>

        <div>
            <label class="label" for="title">Título principal</label>
            <input id="title" name="title" value="<?= e($b['title'] ?? '') ?>" class="field" placeholder="Ej. El aroma que convierte cada mañana en un ritual">
        </div>

        <div>
            <label class="label" for="description">Descripción</label>
            <textarea id="description" name="description" rows="3" class="field"><?= e($b['description'] ?? '') ?></textarea>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="button1_title">Botón principal — texto</label>
                <input id="button1_title" name="button1_title" value="<?= e($b['button1_title'] ?? '') ?>" class="field" placeholder="Ver menú">
            </div>
            <div>
                <label class="label" for="button1_url">Botón principal — enlace</label>
                <input id="button1_url" name="button1_url" value="<?= e($b['button1_url'] ?? '') ?>" class="field" placeholder="/menu">
            </div>
            <div>
                <label class="label" for="button2_title">Botón secundario — texto</label>
                <input id="button2_title" name="button2_title" value="<?= e($b['button2_title'] ?? '') ?>" class="field" placeholder="Reservar mesa">
            </div>
            <div>
                <label class="label" for="button2_url">Botón secundario — enlace</label>
                <input id="button2_url" name="button2_url" value="<?= e($b['button2_url'] ?? '') ?>" class="field" placeholder="/reservas">
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 pt-2">
            <div>
                <label class="label" for="bg_image">Imagen del banner</label>
                <input id="bg_image" name="bg_image" type="file" accept="image/*" data-preview-input="#banner-bg-preview" class="field text-xs">
                <?php if (!empty($b['bg_image'])): ?>
                    <img id="banner-bg-preview" src="<?= e(upload_path((string) $b['bg_image'])) ?>" alt="" class="mt-3 h-32 w-full rounded-xl object-cover border border-sand">
                    <label class="mt-2 inline-flex items-center gap-2 text-xs text-red-700">
                        <input type="checkbox" name="remove_bg_image" value="1"> Quitar imagen actual
                    </label>
                <?php else: ?>
                    <img id="banner-bg-preview" src="" alt="" class="mt-3 hidden h-32 w-full rounded-xl object-cover border border-sand">
                <?php endif; ?>
            </div>

            <div>
                <label class="label" for="video">Video opcional (MP4 / WebM)</label>
                <input id="video" name="video" type="file" accept="video/mp4,video/webm,video/quicktime" class="field text-xs">
                <?php if (!empty($b['video'])): ?>
                    <p class="mt-2 text-xs text-espresso-600">Video actual: <?= e($b['video']) ?></p>
                    <label class="mt-1 inline-flex items-center gap-2 text-xs text-red-700">
                        <input type="checkbox" name="remove_video" value="1"> Quitar video actual
                    </label>
                <?php endif; ?>
            </div>
        </div>

        <label class="inline-flex items-center gap-2 pt-2 text-sm font-medium text-espresso-900">
            <input type="checkbox" name="active" value="1" <?= (!isset($b['active']) || (int) $b['active'] === 1) ? 'checked' : '' ?> class="h-4 w-4 accent-espresso-800">
            Banner visible en el sitio público
        </label>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="btn-primary">Guardar banner</button>
        <a href="<?= url('/admin/banners') ?>" class="btn-soft">Cancelar</a>
    </div>
</form>
