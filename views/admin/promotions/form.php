<?php
/** @var array|null $promotion */
/** @var array $selectedProducts */
/** @var array $products */
/** @var string $action */
$pr = $promotion ?? [];
?>
<form method="post" action="<?= url($action) ?>" enctype="multipart/form-data" class="max-w-3xl space-y-6">
    <?= csrf_field() ?>
    <div class="admin-card p-6 space-y-4">
        <div class="grid gap-4 sm:grid-cols-[1fr_130px]">
            <div>
                <label class="label" for="title">Título de la promoción *</label>
                <input id="title" name="title" required value="<?= e($pr['title'] ?? '') ?>" class="field" placeholder="Ej. Dúo de Tarde">
            </div>
            <div>
                <label class="label" for="sort">Orden</label>
                <input id="sort" name="sort" type="number" value="<?= (int) ($pr['sort'] ?? 0) ?>" class="field">
            </div>
        </div>

        <div>
            <label class="label" for="description">Descripción</label>
            <textarea id="description" name="description" rows="2" class="field"><?= e($pr['description'] ?? '') ?></textarea>
        </div>

        <div class="grid gap-4 sm:grid-cols-4">
            <div>
                <label class="label" for="promo_type">Tipo</label>
                <select id="promo_type" name="promo_type" class="field">
                    <option value="combo" <?= ($pr['promo_type'] ?? 'combo') === 'combo' ? 'selected' : '' ?>>Combo</option>
                    <option value="percentage" <?= ($pr['promo_type'] ?? '') === 'percentage' ? 'selected' : '' ?>>Porcentaje (%)</option>
                    <option value="fixed" <?= ($pr['promo_type'] ?? '') === 'fixed' ? 'selected' : '' ?>>Monto fijo</option>
                </select>
            </div>
            <div>
                <label class="label" for="discount_value">Descuento (% o <?= e(currency_symbol()) ?>)</label>
                <input id="discount_value" name="discount_value" type="number" step="0.01" min="0" value="<?= e(isset($pr['discount_value']) ? (string) $pr['discount_value'] : '0') ?>" class="field">
            </div>
            <div>
                <label class="label" for="combo_price">Precio combo (opcional)</label>
                <input id="combo_price" name="combo_price" type="number" step="0.01" min="0" value="<?= e(isset($pr['combo_price']) && $pr['combo_price'] !== null ? (string) $pr['combo_price'] : '') ?>" class="field">
            </div>
            <div>
                <label class="label" for="code">Código (opcional)</label>
                <input id="code" name="code" value="<?= e($pr['code'] ?? '') ?>" class="field uppercase" placeholder="TARDE24">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="starts_at">Válida desde</label>
                <input id="starts_at" name="starts_at" type="date" value="<?= e($pr['starts_at'] ?? '') ?>" class="field">
            </div>
            <div>
                <label class="label" for="ends_at">Válida hasta</label>
                <input id="ends_at" name="ends_at" type="date" value="<?= e($pr['ends_at'] ?? '') ?>" class="field">
            </div>
        </div>

        <div>
            <label class="label" for="image">Imagen promocional</label>
            <input id="image" name="image" type="file" accept="image/*" data-preview-input="#promo-img-preview" class="field text-xs">
            <?php if (!empty($pr['image'])): ?>
                <img id="promo-img-preview" src="<?= e(upload_path((string) $pr['image'])) ?>" alt="" class="mt-3 h-32 w-56 rounded-xl object-cover border border-sand">
                <label class="mt-2 inline-flex items-center gap-2 text-xs text-red-700">
                    <input type="checkbox" name="remove_image" value="1"> Quitar imagen actual
                </label>
            <?php else: ?>
                <img id="promo-img-preview" src="" alt="" class="mt-3 hidden h-32 w-56 rounded-xl object-cover border border-sand">
            <?php endif; ?>
        </div>

        <div>
            <p class="label">Productos incluidos (para combos)</p>
            <div class="grid max-h-52 gap-2 overflow-y-auto rounded-2xl border border-sand bg-cream p-3 sm:grid-cols-2">
                <?php foreach ($products as $prod): ?>
                    <label class="flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-xs border border-sand">
                        <input type="checkbox" name="product_ids[]" value="<?= (int) $prod['id'] ?>" <?= in_array((int) $prod['id'], $selectedProducts, true) ? 'checked' : '' ?> class="h-4 w-4 accent-espresso-800">
                        <span class="flex-1 truncate font-medium text-espresso-900"><?= e($prod['name']) ?></span>
                        <span class="text-espresso-500"><?= e(money((float) $prod['price'], true)) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="flex flex-wrap gap-5 pt-2 text-sm font-medium text-espresso-900">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="active" value="1" <?= (!isset($pr['active']) || (int) $pr['active'] === 1) ? 'checked' : '' ?> class="h-4 w-4 accent-espresso-800">
                Activa
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="featured" value="1" <?= (!empty($pr['featured'])) ? 'checked' : '' ?> class="h-4 w-4 accent-espresso-800">
                Destacar en página de inicio
            </label>
        </div>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="btn-primary">Guardar promoción</button>
        <a href="<?= url('/admin/promotions') ?>" class="btn-soft">Cancelar</a>
    </div>
</form>
