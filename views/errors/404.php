<section class="container-x py-24 text-center">
    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-latte text-espresso-700">
        <?= icon('coffee', 'h-8 w-8') ?>
    </span>
    <p class="mt-6 text-xs font-bold uppercase tracking-[0.22em] text-caramel-600">Error 404</p>
    <h1 class="mt-2 font-display text-4xl font-semibold text-espresso-900">No encontramos esta página</h1>
    <p class="mx-auto mt-3 max-w-md text-sm text-espresso-600">Puede que el enlace haya cambiado o que el producto ya no esté en nuestra carta.</p>
    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
        <a href="<?= url('/') ?>" class="btn-primary">Volver al inicio</a>
        <a href="<?= url('/menu') ?>" class="btn-outline">Explorar el menú</a>
    </div>
</section>
