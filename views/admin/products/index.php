<?php
/** @var array $products */
/** @var array $categories */
/** @var string $search */
/** @var int $categoryId */
/** @var string $sort */
?>
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <form method="get" action="<?= url('/admin/products') ?>" class="flex flex-wrap items-center gap-2 flex-1">
        <input type="search" name="q" value="<?= e($search) ?>" placeholder="Buscar producto..." class="field py-2 sm:w-56">
        <select name="category_id" onchange="this.form.submit()" class="field py-2 sm:w-48">
            <option value="0">Todas las categorías</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>" <?= $categoryId === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="sort" onchange="this.form.submit()" class="field py-2 sm:w-44">
            <option value="orden" <?= $sort === 'orden' ? 'selected' : '' ?>>Por orden</option>
            <option value="recientes" <?= $sort === 'recientes' ? 'selected' : '' ?>>Más recientes</option>
            <option value="nombre" <?= $sort === 'nombre' ? 'selected' : '' ?>>Nombre A–Z</option>
            <option value="precio_asc" <?= $sort === 'precio_asc' ? 'selected' : '' ?>>Menor precio</option>
            <option value="precio_desc" <?= $sort === 'precio_desc' ? 'selected' : '' ?>>Mayor precio</option>
        </select>
        <button type="submit" class="btn-soft py-2 text-xs">Filtrar</button>
    </form>
    <a href="<?= url('/admin/products/create') ?>" class="btn-primary py-2.5 text-xs"><?= icon('plus', 'h-4 w-4') ?> Nuevo producto</a>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-sand bg-cream text-xs uppercase tracking-wider text-espresso-600">
                <tr>
                    <th class="px-4 py-3.5">Producto</th>
                    <th class="px-4 py-3.5">Categoría</th>
                    <th class="px-4 py-3.5">Precio</th>
                    <th class="px-4 py-3.5">Stock</th>
                    <th class="px-4 py-3.5">Orden</th>
                    <th class="px-4 py-3.5">Disponibilidad</th>
                    <th class="px-4 py-3.5">Destacado</th>
                    <th class="px-4 py-3.5">Estado</th>
                    <th class="px-4 py-3.5 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand">
                <?php if (empty($products)): ?>
                    <tr><td colspan="9" class="px-5 py-10 text-center text-espresso-500">No se encontraron productos.</td></tr>
                <?php endif; ?>
                <?php foreach ($products as $p): ?>
                    <tr class="hover:bg-cream/60">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <?php if (!empty($p['image'])): ?>
                                    <img src="<?= e(upload_path((string) $p['image'])) ?>" alt="" class="h-11 w-11 rounded-lg object-cover border border-sand shrink-0">
                                <?php else: ?>
                                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-latte text-espresso-400 shrink-0"><?= icon('coffee', 'h-5 w-5') ?></div>
                                <?php endif; ?>
                                <div class="min-w-0">
                                    <a href="<?= url('/admin/products/' . (int) $p['id'] . '/edit') ?>" class="font-semibold text-espresso-950 hover:text-caramel-700 truncate block"><?= e($p['name']) ?></a>
                                    <p class="text-[11px] text-espresso-500"><?= (int) $p['images_count'] ?> img<?= !empty($p['prep_time_minutes']) ? ' · ' . (int) $p['prep_time_minutes'] . ' min' : '' ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-espresso-700"><?= e($p['category_name'] ?? 'Sin categoría') ?></td>
                        <td class="px-4 py-3 font-semibold text-espresso-950"><?= e(money((float) $p['price'], true)) ?></td>
                        <td class="px-4 py-3 text-xs text-espresso-700">
                            <?php if ($p['stock_qty'] === null): ?>
                                <span class="text-espresso-400">Ilimitado</span>
                            <?php else: ?>
                                <span class="font-bold <?= (int) $p['stock_qty'] <= (int) $p['low_stock_threshold'] ? 'text-red-700' : 'text-espresso-800' ?>"><?= (int) $p['stock_qty'] ?> unid.</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3">
                            <form method="post" action="<?= url('/admin/products/' . (int) $p['id'] . '/sort') ?>" class="inline-flex items-center gap-1">
                                <?= csrf_field() ?>
                                <input type="number" name="sort" min="0" value="<?= (int) $p['sort'] ?>" aria-label="Orden de <?= e($p['name']) ?>" class="w-14 rounded-lg border border-sand bg-white px-2 py-1 text-xs text-center font-semibold text-espresso-900">
                                <button type="submit" title="Guardar orden" class="rounded-lg border border-sand bg-cream px-2 py-1 text-[11px] font-semibold text-espresso-700 hover:bg-latte">OK</button>
                            </form>
                        </td>
                        <td class="px-4 py-3">
                            <form method="post" action="<?= url('/admin/products/' . (int) $p['id'] . '/toggle-stock') ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="rounded-full border px-2.5 py-0.5 text-xs font-semibold <?= (int) $p['in_stock'] === 1 ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-red-200 bg-red-50 text-red-700' ?>">
                                    <?= (int) $p['in_stock'] === 1 ? 'Disponible' : 'Agotado' ?>
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3">
                            <form method="post" action="<?= url('/admin/products/' . (int) $p['id'] . '/toggle-featured') ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="rounded-full border px-2.5 py-0.5 text-xs font-semibold <?= (int) $p['featured'] === 1 ? 'border-caramel-300 bg-caramel-100 text-caramel-800' : 'border-sand bg-white text-espresso-400' ?>">
                                    <?= (int) $p['featured'] === 1 ? '★ Sí' : 'No' ?>
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3">
                            <form method="post" action="<?= url('/admin/products/' . (int) $p['id'] . '/toggle-active') ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="rounded-full border px-2.5 py-0.5 text-xs font-semibold <?= (int) $p['active'] === 1 ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-stone-200 bg-stone-100 text-stone-600' ?>">
                                    <?= (int) $p['active'] === 1 ? 'Activo' : 'Oculto' ?>
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="<?= url('/admin/products/' . (int) $p['id'] . '/edit') ?>" class="inline-flex rounded-lg border border-sand px-3 py-1.5 text-xs font-semibold text-espresso-800 hover:bg-latte">Editar</a>
                            <form method="post" action="<?= url('/admin/products/' . (int) $p['id'] . '/delete') ?>" class="inline" data-confirm="¿Eliminar este producto del catálogo? Los pedidos históricos conservarán el nombre y precio.">
                                <?= csrf_field() ?>
                                <button type="submit" class="ml-1 inline-flex rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
