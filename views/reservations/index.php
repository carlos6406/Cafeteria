<?php
/** @var array $hours */
/** @var string|null $success */
/** @var string|null $error */
?>
<section class="bg-espresso-950 py-14 text-white">
    <div class="container-x">
        <span class="badge-dark">Reservas</span>
        <h1 class="mt-3 font-display text-4xl font-semibold sm:text-5xl">Reserva tu mesa</h1>
        <p class="mt-2 max-w-xl text-sm text-espresso-200 sm:text-base">Asegura tu espacio favorito para disfrutar con tranquilidad de nuestro café y repostería.</p>
    </div>
</section>

<section class="container-x py-12 sm:py-16">
    <div class="grid gap-8 lg:grid-cols-[1.4fr_1fr]">
        <div class="card p-7 sm:p-9">
            <h2 class="font-display text-2xl font-semibold text-espresso-950">Solicitar una reserva</h2>
            <p class="mt-1 text-sm text-espresso-600"><?= e(setting('reservation_notice', 'Las reservas quedan sujetas a confirmación por teléfono o WhatsApp.')) ?></p>

            <?php if ($success): ?>
                <div class="mt-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                    <?= icon('check-circle', 'h-5 w-5 shrink-0 mt-0.5') ?><span><?= e($success) ?></span>
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="mt-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-800">
                    <?= icon('alert', 'h-5 w-5 shrink-0 mt-0.5') ?><span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= url('/reservas') ?>" class="mt-6 space-y-4">
                <?= csrf_field() ?>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="res-name">Nombre completo *</label>
                        <input id="res-name" name="customer_name" required value="<?= e(old('customer_name')) ?>" class="field" placeholder="Ej. Camila Paredes">
                    </div>
                    <div>
                        <label class="label" for="res-phone">Teléfono / WhatsApp *</label>
                        <input id="res-phone" name="phone" required value="<?= e(old('phone')) ?>" class="field" placeholder="+591 64866872">
                    </div>
                </div>
                <div>
                    <label class="label" for="res-email">Correo electrónico (opcional)</label>
                    <input id="res-email" name="email" type="email" value="<?= e(old('email')) ?>" class="field" placeholder="correo@ejemplo.com">
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="label" for="res-date">Fecha *</label>
                        <input id="res-date" name="reservation_date" type="date" min="<?= date('Y-m-d') ?>" required value="<?= e(old('reservation_date', date('Y-m-d'))) ?>" class="field">
                    </div>
                    <div>
                        <label class="label" for="res-time">Hora *</label>
                        <input id="res-time" name="reservation_time" type="time" required value="<?= e(old('reservation_time', '10:00')) ?>" class="field">
                    </div>
                    <div>
                        <label class="label" for="res-guests">N.º de personas *</label>
                        <input id="res-guests" name="guests" type="number" min="1" max="30" required value="<?= e(old('guests', '2')) ?>" class="field">
                    </div>
                </div>
                <div>
                    <label class="label" for="res-notes">Observaciones (opcional)</label>
                    <textarea id="res-notes" name="notes" rows="3" class="field" placeholder="Indica si deseas silla de bebé, cumpleaños, zona tranquila, etc."><?= e(old('notes')) ?></textarea>
                </div>
                <button type="submit" class="btn-primary w-full py-3.5">Enviar solicitud de reserva</button>
            </form>
        </div>

        <div class="space-y-6">
            <div class="card p-7">
                <h3 class="font-display text-xl font-semibold text-espresso-950">Horarios disponibles</h3>
                <ul class="mt-4 divide-y divide-sand text-sm">
                    <?php foreach ($hours as $h): ?>
                        <li class="flex justify-between py-2.5">
                            <span class="font-medium text-espresso-900"><?= e($h['day_name']) ?></span>
                            <span class="<?= (int) $h['is_closed'] === 1 ? 'text-espresso-400' : 'text-espresso-700' ?>">
                                <?= (int) $h['is_closed'] === 1 ? 'Cerrado' : e($h['open_time'] . ' – ' . $h['close_time']) ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="card p-7 bg-espresso-900 text-cream border-0">
                <h3 class="font-display text-xl font-semibold text-white">¿Grupo grande o evento?</h3>
                <p class="mt-2 text-sm text-espresso-200">Si planeas una reunión de más de 10 personas, escríbenos directamente para coordinar el espacio ideal.</p>
                <?php if (setting('whatsapp_number')): ?>
                    <a href="<?= e(whatsapp_link('¡Hola! Quisiera consultar por una reserva para grupo.')) ?>" target="_blank" rel="noopener" class="btn-light mt-5 w-full">
                        <?= icon('whatsapp', 'h-4 w-4') ?><span>Coordinar por WhatsApp</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
