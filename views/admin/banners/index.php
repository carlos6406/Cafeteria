<?php /** @var array $banners */ ?>
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <p class="text-sm text-espresso-600">Administra el banner principal del inicio y el contenido visual destacado.</p>
    <a href="<?= url('/admin/banners/create') ?>" class="btn-primary py-2.5 text-xs"><?= icon('plus', 'h-4 w-4') ?> Nuevo banner</a>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-sand bg-cream text-xs uppercase tracking-wider text-espresso-600">
                <tr>
                    <th class="px-5 py-3.5">Vista previa</th>
                    <th class="px-5 py-3.5">Tipo</th>
                    <th class="px-5 py-3.5">Título</th>
                    <th class="px-5 py-3.5">Orden</th>
                    <th class="px-5 py-3.5">Estado</th>
                    <th class="px-5 py-3.5 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand">
                <?php if (empty($banners)): ?>
                    <tr><td colspan="6" class="px-5 py-10 text-center text-espresso-500">No hay banners registrados.</td></tr>
                <?php endif; ?>
                <?php foreach ($banners as $b): ?>
                    <tr class="hover:bg-cream/60">
                        <td class="px-5 py-3">
                            <?php if (!empty($b['bg_image'])): ?>
                                <img src="<?= e(upload_path((string) $b['bg_image'])) ?>" alt="" class="h-12 w-20 rounded-lg object-cover border border-sand">
                            <?php else: ?>
                                <div class="flex h-12 w-20 items-center justify-center rounded-lg bg-latte text-espresso-400"><?= icon('image', 'h-5 w-5') ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3">
                            <span class="rounded-full bg-latte px-2.5 py-1 text-xs font-semibold text-espresso-800"><?= e(strtoupper((string) $b['kind'])) ?></span>
                        </td>
                        <td class="px-5 py-3 font-medium text-espresso-950"><?= e($b['title'] ?: '(Sin título)') ?></td>
                        <td class="px-5 py-3 text-espresso-600"><?= (int) $b['sort'] ?></td>
                        <td class="px-5 py-3">
                            <form method="post" action="<?= url('/admin/banners/' . (int) $b['id'] . '/toggle') ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="rounded-full border px-3 py-1 text-xs font-semibold <?= (int) $b['active'] === 1 ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-stone-200 bg-stone-100 text-stone-600' ?>">
                                    <?= (int) $b['active'] === 1 ? 'Visible' : 'Oculto' ?>
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <a href="<?= url('/admin/banners/' . (int) $b['id'] . '/edit') ?>" class="inline-flex rounded-lg border border-sand px-3 py-1.5 text-xs font-semibold text-espresso-800 hover:bg-latte">Editar</a>
                            <form method="post" action="<?= url('/admin/banners/' . (int) $b['id'] . '/delete') ?>" class="inline" data-confirm="¿Eliminar este banner?">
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
