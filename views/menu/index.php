<?php
/** @var array $categories */
/** @var array|null $activeCategory */
/** @var array $products */
/** @var int $totalAll */
/** @var string $search */
/** @var string $catSlug */
/** @var string $sort */
?>
<section class="bg-espresso-950 py-14 text-white">
    <div class="container-x">
        <span class="badge-dark">Carta completa</span>
        <h1 class="mt-3 font-display text-4xl font-semibold sm:text-5xl">
            <?= $activeCategory ? e($activeCategory['name']) : 'Nuestro Menú' ?>
        </h1>
        <p class="mt-2 max-w-xl text-sm text-espresso-200 sm:text-base">
            <?= $activeCategory && !empty($activeCategory['description'])
                ? e($activeCategory['description'])
                : 'Elige tus cafés favoritos, desayunos frescos y pastelería artesanal para consumir en el local, recoger o recibir por delivery.' ?>
        </p>
    </div>
</section>

<section class="container-x py-10 sm:py-14">
    <!-- Buscador y orden -->
    <form method="get" action="<?= url('/menu') ?>" class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <?php if ($catSlug !== ''): ?>
            <input type="hidden" name="categoria" value="<?= e($catSlug) ?>">
        <?php endif; ?>
        <div class="relative flex-1">
            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-espresso-400"><?= icon('search', 'h-4 w-4') ?></span>
            <input type="search" name="q" value="<?= e($search) ?>" placeholder="Buscar espresso, croissant, cheesecake..." class="field pl-11">
        </div>
        <select name="orden" onchange="this.form.submit()" class="field sm:w-52">
            <option value="destacados" <?= $sort === 'destacados' ? 'selected' : '' ?>>Destacados primero</option>
            <option value="precio_asc" <?= $sort === 'precio_asc' ? 'selected' : '' ?>>Menor precio</option>
            <option value="precio_desc" <?= $sort === 'precio_desc' ? 'selected' : '' ?>>Mayor precio</option>
            <option value="nombre" <?= $sort === 'nombre' ? 'selected' : '' ?>>Nombre A–Z</option>
        </select>
        <button type="submit" class="btn-primary">Buscar</button>
    </form>

    <!-- Chips de categorías -->
    <div class="mt-6 flex flex-wrap gap-2">
        <a href="<?= url('/menu' . ($search !== '' ? '?q=' . rawurlencode($search) : '')) ?>" class="rounded-full border px-4 py-2 text-xs font-semibold transition <?= $catSlug === '' ? 'border-primary bg-primary text-white' : 'border-sand bg-white text-espresso-800 hover:bg-latte' ?>">
            Todos (<?= $totalAll ?>)
        </a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= url('/menu?categoria=' . rawurlencode((string) $cat['slug']) . ($search !== '' ? '&q=' . rawurlencode($search) : '')) ?>" class="rounded-full border px-4 py-2 text-xs font-semibold transition <?= $catSlug === $cat['slug'] ? 'border-primary bg-primary text-white' : 'border-sand bg-white text-espresso-800 hover:bg-latte' ?>">
                <?= e($cat['name']) ?> (<?= (int) $cat['products_count'] ?>)
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($products)): ?>
        <div class="mt-12 rounded-3xl border border-sand bg-white p-12 text-center">
            <p class="font-display text-xl font-semibold text-espresso-900">No encontramos productos</p>
            <p class="mt-2 text-sm text-espresso-600">Prueba con otra búsqueda o explora todas las categorías.</p>
            <a href="<?= url('/menu') ?>" class="btn-outline mt-6">Ver todo el menú</a>
        </div>
    <?php else: ?>
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($products as $product): ?>
                <?php render_partial('partials/product-card', ['product' => $product]); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
