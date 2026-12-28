<?php
/** @var array|null $category */
/** @var string $action */
$c = $category ?? [];
?>
<form method="post" action="<?= url($action) ?>" enctype="multipart/form-data" class="max-w-2xl space-y-6">
    <?= csrf_field() ?>
    <div class="admin-card p-6 space-y-4">
        <div class="grid gap-4 sm:grid-cols-[1fr_140px]">
            <div>
                <label class="label" for="name">Nombre *</label>
                <input id="name" name="name" required value="<?= e($c['name'] ?? '') ?>" class="field" placeholder="Ej. Cafés calientes">
            </div>
            <div>
                <label class="label" for="sort">Orden</label>
                <input id="sort" name="sort" type="number" value="<?= (int) ($c['sort'] ?? 0) ?>" class="field">
            </div>
        </div>

        <div>
            <label class="label" for="description">Descripción</label>
            <textarea id="description" name="description" rows="2" class="field" placeholder="Breve descripción de los productos de esta categoría"><?= e($c['description'] ?? '') ?></textarea>
        </div>

        <div>
            <label class="label" for="image">Imagen opcional</label>
            <input id="image" name="image" type="file" accept="image/*" data-preview-input="#cat-img-preview" class="field text-xs">
            <?php if (!empty($c['image'])): ?>
                <img id="cat-img-preview" src="<?= e(upload_path((string) $c['image'])) ?>" alt="" class="mt-3 h-32 w-48 rounded-xl object-cover border border-sand">
                <label class="mt-2 inline-flex items-center gap-2 text-xs text-red-700">
                    <input type="checkbox" name="remove_image" value="1"> Quitar imagen actual
                </label>
            <?php else: ?>
                <img id="cat-img-preview" src="" alt="" class="mt-3 hidden h-32 w-48 rounded-xl object-cover border border-sand">
            <?php endif; ?>
        </div>

        <label class="inline-flex items-center gap-2 text-sm font-medium text-espresso-900">
            <input type="checkbox" name="active" value="1" <?= (!isset($c['active']) || (int) $c['active'] === 1) ? 'checked' : '' ?> class="h-4 w-4 accent-espresso-800">
            Categoría activa y visible en el sitio público
        </label>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="btn-primary">Guardar categoría</button>
        <a href="<?= url('/admin/categories') ?>" class="btn-soft">Cancelar</a>
    </div>
</form>
