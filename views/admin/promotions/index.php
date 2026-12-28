<?php /** @var array $promotions */ ?>
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <p class="text-sm text-espresso-600">Gestiona combos, descuentos porcentuales, montos fijos y códigos promocionales.</p>
    <a href="<?= url('/admin/promotions/create') ?>" class="btn-primary py-2.5 text-xs"><?= icon('plus', 'h-4 w-4') ?> Nueva promoción</a>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-sand bg-cream text-xs uppercase tracking-wider text-espresso-600">
                <tr>
                    <th class="px-5 py-3.5">Promoción</th>
                    <th class="px-5 py-3.5">Tipo / Beneficio</th>
                    <th class="px-5 py-3.5">Código</th>
                    <th class="px-5 py-3.5">Vigencia</th>
                    <th class="px-5 py-3.5">Estado</th>
                    <th class="px-5 py-3.5 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand">
                <?php if (empty($promotions)): ?>
                    <tr><td colspan="6" class="px-5 py-10 text-center text-espresso-500">No hay promociones registradas.</td></tr>
                <?php endif; ?>
                <?php foreach ($promotions as $pr): ?>
                    <tr class="hover:bg-cream/60">
                        <td class="px-5 py-3">
                            <p class="font-semibold text-espresso-950"><?= e($pr['title']) ?></p>
                            <p class="text-xs text-espresso-500"><?= (int) $pr['products_count'] ?> producto(s) asociado(s)</p>
                        </td>
                        <td class="px-5 py-3 text-xs text-espresso-700">
                            <?php if ($pr['promo_type'] === 'percentage'): ?>
                                <?= e((float) $pr['discount_value'] . '% descuento') ?>
                            <?php elseif ($pr['promo_type'] === 'fixed'): ?>
                                <?= e(money((float) $pr['discount_value'], true) . ' descuento') ?>
                            <?php else: ?>
                                Combo <?= !empty($pr['combo_price']) ? e(money((float) $pr['combo_price'], true)) : '' ?>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3">
                            <?php if (!empty($pr['code'])): ?>
                                <span class="rounded-md bg-latte px-2 py-1 font-mono text-xs font-bold text-espresso-900"><?= e($pr['code']) ?></span>
                            <?php else: ?>
                                <span class="text-espresso-400">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3 text-xs text-espresso-600">
                            <?= !empty($pr['starts_at']) ? e(format_date_es((string) $pr['starts_at'], false)) : 'Siempre' ?>
                            –
                            <?= !empty($pr['ends_at']) ? e(format_date_es((string) $pr['ends_at'], false)) : 'Abierto' ?>
                        </td>
                        <td class="px-5 py-3">
                            <form method="post" action="<?= url('/admin/promotions/' . (int) $pr['id'] . '/toggle') ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="rounded-full border px-3 py-1 text-xs font-semibold <?= (int) $pr['active'] === 1 ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-stone-200 bg-stone-100 text-stone-600' ?>">
                                    <?= (int) $pr['active'] === 1 ? 'Activa' : 'Inactiva' ?>
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <a href="<?= url('/admin/promotions/' . (int) $pr['id'] . '/edit') ?>" class="inline-flex rounded-lg border border-sand px-3 py-1.5 text-xs font-semibold text-espresso-800 hover:bg-latte">Editar</a>
                            <form method="post" action="<?= url('/admin/promotions/' . (int) $pr['id'] . '/delete') ?>" class="inline" data-confirm="¿Eliminar esta promoción?">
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
