<?php
/** @var string $templatePath */
$appName = setting('brand_name', config('app.name'));
$tagline = setting('site_tagline', 'Café de especialidad y pastelería artesanal');
$colorPrimary = safe_color(setting('color_primary', '#4a2c20'), '#4a2c20');
$colorAccent = safe_color(setting('color_accent', '#b07142'), '#b07142');
$colorBg = safe_color(setting('color_bg', '#faf6f1'), '#faf6f1');
$colorSurface = safe_color(setting('color_surface', '#ffffff'), '#ffffff');
$colorInk = safe_color(setting('color_ink', '#241812'), '#241812');
$currency = currency_symbol();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? ($appName . ' — ' . $tagline)) ?></title>
    <meta name="description" content="<?= e($pageDescription ?? setting('site_description', $tagline)) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
    <style>
        :root {
            --color-primary: <?= e($colorPrimary) ?>;
            --color-accent: <?= e($colorAccent) ?>;
            --color-bg: <?= e($colorBg) ?>;
            --color-surface: <?= e($colorSurface) ?>;
            --color-ink: <?= e($colorInk) ?>;
        }
    </style>
    <script>window.__AROMA_CURRENCY__ = <?= json_encode($currency) ?>;</script>
</head>
<body class="flex min-h-screen flex-col overflow-x-clip">
    <?php render_partial('partials/header'); ?>

    <main class="flex-1">
        <?php require $templatePath; ?>
    </main>

    <?php render_partial('partials/footer'); ?>
    <?php render_partial('partials/cart-drawer'); ?>

    <script src="<?= asset('assets/js/app.js') ?>" defer></script>
</body>
</html>
