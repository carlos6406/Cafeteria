<?php /** @var array $hours */ ?>
<form method="post" action="<?= url('/admin/hours') ?>" class="max-w-3xl space-y-6">
    <?= csrf_field() ?>
    <div class="admin-card p-6">
        <p class="text-sm text-espresso-600 mb-5">Estos horarios se reflejan automáticamente en el footer, la página de contacto y la sección de reservas.</p>

        <div class="space-y-3">
            <?php foreach ($hours as $h): ?>
                <?php $dow = (int) $h['day_of_week']; ?>
                <div class="grid items-center gap-3 rounded-2xl border border-sand bg-cream p-4 sm:grid-cols-[140px_1fr_1fr_110px]">
                    <span class="font-semibold text-espresso-950"><?= e($h['day_name']) ?></span>
                    <div>
                        <label class="block text-[10px] uppercase tracking-wider text-espresso-500">Apertura</label>
                        <input type="time" name="days[<?= $dow ?>][open_time]" value="<?= e($h['open_time']) ?>" class="field py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-wider text-espresso-500">Cierre</label>
                        <input type="time" name="days[<?= $dow ?>][close_time]" value="<?= e($h['close_time']) ?>" class="field py-2 text-xs">
                    </div>
                    <label class="inline-flex items-center gap-2 pt-3 text-xs font-semibold text-espresso-800 sm:pt-4">
                        <input type="checkbox" name="days[<?= $dow ?>][is_closed]" value="1" <?= (int) $h['is_closed'] === 1 ? 'checked' : '' ?> class="h-4 w-4 accent-espresso-800">
                        Cerrado
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <button type="submit" class="btn-primary">Guardar horarios</button>
</form>
