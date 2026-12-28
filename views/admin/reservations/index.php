<?php
/** @var array $reservations */
/** @var string $status */
/** @var string $date */
?>
<div class="grid gap-6 lg:grid-cols-[1.5fr_0.85fr] lg:items-start">
    <div>
        <form method="get" action="<?= url('/admin/reservations') ?>" class="mb-4 flex flex-wrap gap-2">
            <select name="status" onchange="this.form.submit()" class="field py-2 text-xs sm:w-44">
                <option value="">Todos los estados</option>
                <?php foreach (reservation_statuses() as $k => $lbl): ?>
                    <option value="<?= e($k) ?>" <?= $status === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="date" name="date" value="<?= e($date) ?>" onchange="this.form.submit()" class="field py-2 text-xs sm:w-44">
            <?php if ($status !== '' || $date !== ''): ?>
                <a href="<?= url('/admin/reservations') ?>" class="btn-soft py-2 text-xs">Limpiar</a>
            <?php endif; ?>
        </form>

        <div class="admin-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-sand bg-cream text-xs uppercase tracking-wider text-espresso-600">
                        <tr>
                            <th class="px-4 py-3.5">Cliente</th>
                            <th class="px-4 py-3.5">Fecha y hora</th>
                            <th class="px-4 py-3.5 text-center">Personas</th>
                            <th class="px-4 py-3.5">Estado</th>
                            <th class="px-4 py-3.5 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand">
                        <?php if (empty($reservations)): ?>
                            <tr><td colspan="5" class="px-5 py-10 text-center text-espresso-500">No hay reservas registradas.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($reservations as $r): ?>
                            <tr class="hover:bg-cream/60">
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-espresso-950"><?= e($r['customer_name']) ?></p>
                                    <p class="text-xs text-espresso-500"><?= e($r['phone']) ?></p>
                                    <?php if (!empty($r['notes'])): ?>
                                        <p class="mt-0.5 text-[11px] italic text-espresso-600"><?= e($r['notes']) ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-espresso-800 whitespace-nowrap">
                                    <p class="font-medium"><?= e(format_date_es((string) $r['reservation_date'], false)) ?></p>
                                    <p class="text-xs text-espresso-500"><?= e($r['reservation_time']) ?></p>
                                </td>
                                <td class="px-4 py-3 text-center font-bold text-espresso-900"><?= (int) $r['guests'] ?></td>
                                <td class="px-4 py-3">
                                    <form method="post" action="<?= url('/admin/reservations/' . (int) $r['id'] . '/status') ?>">
                                        <?= csrf_field() ?>
                                        <select name="status" onchange="this.form.submit()" class="rounded-full border px-2.5 py-1 text-xs font-semibold <?= reservation_status_badge((string) $r['status']) ?>">
                                            <?php foreach (reservation_statuses() as $k => $lbl): ?>
                                                <option value="<?= e($k) ?>" <?= $r['status'] === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form method="post" action="<?= url('/admin/reservations/' . (int) $r['id'] . '/delete') ?>" data-confirm="¿Eliminar esta reserva?">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="admin-card p-6">
        <h2 class="font-display text-lg font-semibold text-espresso-950">Registrar reserva manual</h2>
        <p class="mt-0.5 text-xs text-espresso-500">Para reservas recibidas por teléfono o en el local.</p>
        <form method="post" action="<?= url('/admin/reservations') ?>" class="mt-4 space-y-3.5">
            <?= csrf_field() ?>
            <div>
                <label class="label" for="ar-name">Cliente *</label>
                <input id="ar-name" name="customer_name" required class="field">
            </div>
            <div>
                <label class="label" for="ar-phone">Teléfono *</label>
                <input id="ar-phone" name="phone" required class="field">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="label" for="ar-date">Fecha *</label>
                    <input id="ar-date" name="reservation_date" type="date" required value="<?= date('Y-m-d') ?>" class="field">
                </div>
                <div>
                    <label class="label" for="ar-time">Hora *</label>
                    <input id="ar-time" name="reservation_time" type="time" required value="10:00" class="field">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="label" for="ar-guests">Personas</label>
                    <input id="ar-guests" name="guests" type="number" min="1" max="30" value="2" class="field">
                </div>
                <div>
                    <label class="label" for="ar-status">Estado</label>
                    <select id="ar-status" name="status" class="field">
                        <?php foreach (reservation_statuses() as $k => $lbl): ?>
                            <option value="<?= e($k) ?>" <?= $k === 'confirmed' ? 'selected' : '' ?>><?= e($lbl) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div>
                <label class="label" for="ar-notes">Observaciones</label>
                <textarea id="ar-notes" name="notes" rows="2" class="field"></textarea>
            </div>
            <button type="submit" class="btn-primary w-full">Guardar reserva</button>
        </form>
    </div>
</div>
