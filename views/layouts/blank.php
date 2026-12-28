<?php
/** @var string $templatePath */
$appName = setting('brand_name', config('app.name'));
$colorPrimary = safe_color(setting('color_primary', '#4a2c20'), '#4a2c20');
$colorAccent = safe_color(setting('color_accent', '#b07142'), '#b07142');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? ('Ingresar — ' . $appName)) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
    <style>
        :root {
            --color-primary: <?= e($colorPrimary) ?>;
            --color-accent: <?= e($colorAccent) ?>;
        }
    </style>
</head>
<body class="min-h-screen bg-espresso-950 text-cream">
    <?php require $templatePath; ?>
</body>
</html>
