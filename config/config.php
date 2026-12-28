<?php
/**
 * Configuración global de la aplicación.
 * Lee variables de entorno desde el archivo .env (si existe).
 */

declare(strict_types=1);

$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        [$key, $value] = array_pad(explode('=', $line, 2), 2, '');
        $key = trim($key);
        $value = trim($value);
        if ($key === '') {
            continue;
        }
        if (strlen($value) >= 2 && (($value[0] === '"' && $value[-1] === '"') || ($value[0] === "'" && $value[-1] === "'"))) {
            $value = substr($value, 1, -1);
        }
        if (getenv($key) === false) {
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
}

$rawDbPath = trim((string) (getenv('DB_PATH') ?: ''));
if ($rawDbPath === '') {
    $dbPath = dirname(__DIR__) . '/database/db_cafeteria.sqlite';
} elseif (preg_match('/^([a-zA-Z]:[\\\\\/]|\/)/', $rawDbPath) === 1) {
    $dbPath = $rawDbPath;
} else {
    $dbPath = dirname(__DIR__) . '/' . ltrim($rawDbPath, '/\\');
}

return [
    'app' => [
        'name'     => getenv('APP_NAME') ?: 'Cafetería Aroma',
        'env'      => getenv('APP_ENV') ?: 'local',
        'debug'    => filter_var(getenv('APP_DEBUG') ?: 'true', FILTER_VALIDATE_BOOL),
        'url'      => rtrim((string) (getenv('APP_URL') ?: 'http://localhost:8000'), '/'),
        'timezone' => getenv('APP_TIMEZONE') ?: 'America/Lima',
    ],
    'database' => [
        'path' => $dbPath,
    ],
    'auth' => [
        'user' => getenv('ADMIN_USER') ?: 'admin',
        'pass' => getenv('ADMIN_PASS') ?: 'aroma2026',
    ],
    'uploads' => [
        'dir'       => dirname(__DIR__) . '/public/assets/uploads',
        'url_base'  => '/assets/uploads',
        'max_size'  => 12 * 1024 * 1024, // 12 MB
        'image_ext' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
        'video_ext' => ['mp4', 'webm', 'mov'],
    ],
];
