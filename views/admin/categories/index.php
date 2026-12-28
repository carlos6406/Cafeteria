<?php /** @var array $categories */ ?>
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <p class="text-sm text-espresso-600">Organiza tu carta en categorías visibles dinámicamente en el inicio y el menú.</p>
    <a href="<?= url('/admin/categories/create') ?>" class="btn-primary py-2.5 text-xs"><?= icon('plus', 'h-4 w-4') ?> Nueva categoría</a>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-sand bg-cream text-xs uppercase tracking-wider text-espresso-600">
                <tr>
                    <th class="px-5 py-3.5">Imagen</th>
                    <th class="px-5 py-3.5">Nombre</th>
                    <th class="px-5 py-3.5">Productos</th>
                    <th class="px-5 py-3.5">Orden</th>
                    <th class="px-5 py-3.5">Estado</th>
                    <th class="px-5 py-3.5 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand">
                <?php if (empty($categories)): ?>
                    <tr><td colspan="6" class="px-5 py-10 text-center text-espresso-500">No hay categorías creadas.</td></tr>
                <?php endif; ?>
                <?php foreach ($categories as $c): ?>
                    <tr class="hover:bg-cream/60">
                        <td class="px-5 py-3">
                            <?php if (!empty($c['image'])): ?>
                                <img src="<?= e(upload_path((string) $c['image'])) ?>" alt="" class="h-12 w-16 rounded-lg object-cover border border-sand">
                            <?php else: ?>
                                <div class="flex h-12 w-16 items-center justify-center rounded-lg bg-latte text-espresso-400"><?= icon('layers', 'h-5 w-5') ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3">
                            <p class="font-semibold text-espresso-950"><?= e($c['name']) ?></p>
                            <p class="text-xs text-espresso-500 line-clamp-1"><?= e($c['description']) ?></p>
                        </td>
                        <td class="px-5 py-3 text-espresso-700"><?= (int) $c['products_count'] ?></td>
                        <td class="px-5 py-3">
                            <form method="post" action="<?= url('/admin/categories/' . (int) $c['id'] . '/sort') ?>" class="inline-flex items-center gap-1">
                                <?= csrf_field() ?>
                                <input type="number" name="sort" min="0" value="<?= (int) $c['sort'] ?>" aria-label="Orden de <?= e($c['name']) ?>" class="w-16 rounded-lg border border-sand bg-white px-2 py-1 text-xs text-center font-semibold text-espresso-900">
                                <button type="submit" title="Guardar orden" class="rounded-lg border border-sand bg-cream px-2 py-1 text-[11px] font-semibold text-espresso-700 hover:bg-latte">OK</button>
                            </form>
                        </td>
                        <td class="px-5 py-3">
                            <form method="post" action="<?= url('/admin/categories/' . (int) $c['id'] . '/toggle') ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="rounded-full border px-3 py-1 text-xs font-semibold <?= (int) $c['active'] === 1 ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-stone-200 bg-stone-100 text-stone-600' ?>">
                                    <?= (int) $c['active'] === 1 ? 'Activa' : 'Inactiva' ?>
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <a href="<?= url('/admin/categories/' . (int) $c['id'] . '/edit') ?>" class="inline-flex rounded-lg border border-sand px-3 py-1.5 text-xs font-semibold text-espresso-800 hover:bg-latte">Editar</a>
                            <form method="post" action="<?= url('/admin/categories/' . (int) $c['id'] . '/delete') ?>" class="inline" data-confirm="¿Eliminar esta categoría? Los productos seguirán existiendo sin categoría.">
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
