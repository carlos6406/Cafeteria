<?php
/** @var string|null $error */
$pageTitle = 'Ingresar — Panel administrativo';
$appName = setting('brand_name', config('app.name'));
?>
<div class="flex min-h-screen items-center justify-center px-5 py-12">
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-caramel-500 text-white shadow-soft">
                <?= icon('coffee', 'h-8 w-8') ?>
            </span>
            <h1 class="mt-5 font-display text-3xl font-semibold text-white"><?= e($appName) ?></h1>
            <p class="mt-1.5 text-sm text-espresso-300">Panel de administración</p>
        </div>

        <div class="rounded-4xl border border-white/10 bg-white p-8 text-ink shadow-card">
            <?php if ($error): ?>
                <div class="mb-5 flex items-center gap-2 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                    <?= icon('alert', 'h-4 w-4 shrink-0') ?><span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= url('/admin/login') ?>" class="space-y-5">
                <?= csrf_field() ?>
                <div>
                    <label for="user" class="label">Usuario</label>
                    <input id="user" name="user" type="text" value="<?= e(old('user')) ?>" autocomplete="username" required autofocus class="field">
                </div>
                <div>
                    <label for="password" class="label">Contraseña</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="field">
                </div>
                <button type="submit" class="btn-primary w-full py-3.5">Ingresar al panel</button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-espresso-400">Acceso restringido al equipo administrador.</p>
        <p class="mt-2 text-center text-xs"><a href="<?= url('/') ?>" class="text-caramel-300 hover:underline">← Volver al sitio público</a></p>
    </div>
</div>
