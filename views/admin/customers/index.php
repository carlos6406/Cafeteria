<?php
/** @var array $customers */
/** @var string $search */
?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-4">
    <p class="text-sm text-espresso-600">Clientes registrados automáticamente a partir de los pedidos realizados (sin duplicados por teléfono).</p>
    <form method="get" action="<?= url('/admin/customers') ?>" class="flex gap-2">
        <input type="search" name="q" value="<?= e($search) ?>" placeholder="Nombre, teléfono o correo..." class="field py-2 text-xs sm:w-60">
        <button type="submit" class="btn-soft py-2 text-xs">Buscar</button>
    </form>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-sand bg-cream text-xs uppercase tracking-wider text-espresso-600">
                <tr>
                    <th class="px-5 py-3.5">Cliente</th>
                    <th class="px-5 py-3.5">Teléfono</th>
                    <th class="px-5 py-3.5">Correo</th>
                    <th class="px-5 py-3.5 text-center">Pedidos</th>
                    <th class="px-5 py-3.5 text-right">Total comprado</th>
                    <th class="px-5 py-3.5">Último pedido</th>
                    <th class="px-5 py-3.5 text-right">Detalle</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand">
                <?php if (empty($customers)): ?>
                    <tr><td colspan="7" class="px-5 py-10 text-center text-espresso-500">Aún no hay clientes registrados.</td></tr>
                <?php endif; ?>
                <?php foreach ($customers as $c): ?>
                    <tr class="hover:bg-cream/60">
                        <td class="px-5 py-3 font-semibold text-espresso-950"><?= e($c['name']) ?></td>
                        <td class="px-5 py-3 text-espresso-700"><?= e($c['phone']) ?></td>
                        <td class="px-5 py-3 text-espresso-600"><?= e($c['email'] ?: '—') ?></td>
                        <td class="px-5 py-3 text-center font-semibold text-espresso-900"><?= (int) $c['orders_count'] ?></td>
                        <td class="px-5 py-3 text-right font-bold text-espresso-950"><?= e(money((float) $c['total_spent'], true)) ?></td>
                        <td class="px-5 py-3 text-xs text-espresso-600"><?= e(format_date_es($c['last_order_at'])) ?></td>
                        <td class="px-5 py-3 text-right">
                            <a href="<?= url('/admin/customers/' . (int) $c['id']) ?>" class="inline-flex rounded-lg border border-sand px-3 py-1.5 text-xs font-semibold text-espresso-800 hover:bg-latte">Ver</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
