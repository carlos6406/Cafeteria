<?php
/** @var array|null $product */
/** @var array $images */
/** @var array $categories */
/** @var string $action */
$p = $product ?? [];
$isEdit = !empty($p['id']);
?>
<div class="grid gap-6 lg:grid-cols-[1.45fr_1fr] lg:items-start">
    <form method="post" action="<?= url($action) ?>" enctype="multipart/form-data" class="admin-card p-6 space-y-5">
        <?= csrf_field() ?>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="name">Nombre del producto *</label>
                <input id="name" name="name" required value="<?= e($p['name'] ?? '') ?>" class="field" placeholder="Ej. Cappuccino de la Casa">
            </div>
            <div>
                <label class="label" for="category_id">Categoría</label>
                <select id="category_id" name="category_id" class="field">
                    <option value="">Sin categoría</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= (int) ($p['category_id'] ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label class="label" for="description">Descripción</label>
            <textarea id="description" name="description" rows="3" class="field" placeholder="Ingredientes, notas de cata, tamaño..."><?= e($p['description'] ?? '') ?></textarea>
        </div>

        <div class="grid gap-4 sm:grid-cols-4">
            <div>
                <label class="label" for="price">Precio (<?= e(currency_symbol()) ?>) *</label>
                <input id="price" name="price" type="number" step="0.01" min="0" required value="<?= e(isset($p['price']) ? (string) $p['price'] : '') ?>" class="field">
            </div>
            <div>
                <label class="label" for="prep_time_minutes">Prep. (min)</label>
                <input id="prep_time_minutes" name="prep_time_minutes" type="number" min="1" value="<?= e(isset($p['prep_time_minutes']) ? (string) $p['prep_time_minutes'] : '') ?>" class="field" placeholder="Opcional">
            </div>
            <div>
                <label class="label" for="stock_qty">Stock (opcional)</label>
                <input id="stock_qty" name="stock_qty" type="number" min="0" value="<?= e(isset($p['stock_qty']) && $p['stock_qty'] !== null ? (string) $p['stock_qty'] : '') ?>" class="field" placeholder="Vacío = ilimitado">
            </div>
            <div>
                <label class="label" for="low_stock_threshold">Alerta poco stock</label>
                <input id="low_stock_threshold" name="low_stock_threshold" type="number" min="1" value="<?= (int) ($p['low_stock_threshold'] ?? 5) ?>" class="field">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="images">Subir imágenes (puedes seleccionar varias)</label>
                <input id="images" name="images[]" type="file" accept="image/*" multiple class="field text-xs">
                <p class="mt-1 text-[11px] text-espresso-500">JPG, PNG, WebP o GIF (máx. 12 MB cada una).</p>
            </div>
            <div>
                <label class="label" for="sort">Orden en el menú</label>
                <input id="sort" name="sort" type="number" value="<?= (int) ($p['sort'] ?? 0) ?>" class="field">
            </div>
        </div>

        <div class="flex flex-wrap gap-5 border-t border-sand pt-4 text-sm font-medium text-espresso-900">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="active" value="1" <?= (!isset($p['active']) || (int) $p['active'] === 1) ? 'checked' : '' ?> class="h-4 w-4 accent-espresso-800">
                Activo (visible)
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="in_stock" value="1" <?= (!isset($p['in_stock']) || (int) $p['in_stock'] === 1) ? 'checked' : '' ?> class="h-4 w-4 accent-espresso-800">
                Disponible para pedir
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="featured" value="1" <?= (!empty($p['featured'])) ? 'checked' : '' ?> class="h-4 w-4 accent-espresso-800">
                Destacado en inicio
            </label>
        </div>

        <div class="flex flex-wrap gap-3 pt-2">
            <button type="submit" class="btn-primary"><?= $isEdit ? 'Guardar cambios' : 'Crear producto' ?></button>
            <a href="<?= url('/admin/products') ?>" class="btn-soft">Volver al listado</a>
        </div>
    </form>

    <?php if ($isEdit): ?>
        <div class="admin-card p-6">
            <h2 class="font-display text-lg font-semibold text-espresso-950">Galería de imágenes</h2>
            <p class="mt-0.5 text-xs text-espresso-500">La primera imagen marcada como principal se mostrará en la carta.</p>

            <?php if (empty($images)): ?>
                <p class="mt-4 rounded-xl border border-dashed border-sand bg-cream p-6 text-center text-xs text-espresso-500">Sin imágenes todavía.</p>
            <?php else: ?>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <?php foreach ($images as $img): ?>
                        <div class="overflow-hidden rounded-2xl border <?= (int) $img['is_primary'] === 1 ? 'border-caramel-500 ring-2 ring-caramel-200' : 'border-sand' ?> bg-cream">
                            <img src="<?= e(upload_path((string) $img['path'])) ?>" alt="" class="aspect-square w-full object-cover">
                            <div class="flex items-center justify-between gap-1 p-2">
                                <?php if ((int) $img['is_primary'] === 1): ?>
                                    <span class="text-[10px] font-bold uppercase text-caramel-700">Principal</span>
                                <?php else: ?>
                                    <form method="post" action="<?= url('/admin/products/' . (int) $p['id'] . '/images/' . (int) $img['id'] . '/primary') ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-[10px] font-semibold text-espresso-700 hover:underline">Hacer principal</button>
                                    </form>
                                <?php endif; ?>
                                <form method="post" action="<?= url('/admin/products/' . (int) $p['id'] . '/images/' . (int) $img['id'] . '/delete') ?>" data-confirm="¿Eliminar esta imagen?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-[10px] font-semibold text-red-700 hover:underline">Borrar</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
