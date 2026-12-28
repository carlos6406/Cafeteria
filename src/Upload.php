<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

/**
 * Gestión segura de archivos subidos (imágenes y videos).
 */
final class Upload
{
    private const IMAGE_MIMES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    private const VIDEO_MIMES = ['video/mp4', 'video/webm', 'video/quicktime'];

    /**
     * Procesa un único archivo de $_FILES[$field].
     */
    public static function store(string $field, string $subdir, string $type = 'image'): ?string
    {
        if (!isset($_FILES[$field]) || !is_array($_FILES[$field])) {
            return null;
        }

        $file = $_FILES[$field];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Error al subir el archivo (código ' . $file['error'] . ').');
        }

        $maxSize = (int) config('uploads.max_size');
        if ($file['size'] > $maxSize) {
            throw new RuntimeException('El archivo supera el tamaño máximo permitido (12 MB).');
        }

        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $ext = preg_replace('/[^a-z0-9]/', '', $ext) ?? '';

        $allowedImages = (array) config('uploads.image_ext');
        $allowedVideos = (array) config('uploads.video_ext');

        $allowed = match ($type) {
            'image' => $allowedImages,
            'video' => $allowedVideos,
            'any'   => array_merge($allowedImages, $allowedVideos),
            default => $allowedImages,
        };

        if (!in_array($ext, $allowed, true)) {
            throw new RuntimeException('Tipo de archivo no permitido: .' . $ext);
        }

        // Validación real de tipo MIME si fileinfo está disponible.
        if (function_exists('finfo_open') && is_file($file['tmp_name'])) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = $finfo ? (string) finfo_file($finfo, $file['tmp_name']) : '';
            if ($finfo) {
                finfo_close($finfo);
            }
            $allowedMimes = match ($type) {
                'image' => self::IMAGE_MIMES,
                'video' => self::VIDEO_MIMES,
                'any'   => array_merge(self::IMAGE_MIMES, self::VIDEO_MIMES),
                default => self::IMAGE_MIMES,
            };
            if ($mime !== '' && !in_array($mime, $allowedMimes, true)) {
                throw new RuntimeException('El contenido del archivo no corresponde a un formato válido (' . $mime . ').');
            }
        }

        $safeSubdir = preg_replace('/[^a-zA-Z0-9_\-\/]/', '', trim($subdir, '/')) ?: 'misc';
        $base = (string) config('uploads.dir');
        $targetDir = $base . '/' . $safeSubdir;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $name = date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
        $destination = $targetDir . '/' . $name;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException('No se pudo guardar el archivo subido.');
        }

        return $safeSubdir . '/' . $name;
    }

    /**
     * Procesa múltiples archivos de $_FILES[$field] (input multiple).
     *
     * @return array<int,string>
     */
    public static function storeMany(string $field, string $subdir, string $type = 'image'): array
    {
        if (!isset($_FILES[$field]) || !is_array($_FILES[$field]['name'] ?? null)) {
            return [];
        }

        $saved = [];
        $files = $_FILES[$field];
        $count = is_array($files['name']) ? count($files['name']) : 0;

        for ($i = 0; $i < $count; $i++) {
            if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            $_FILES['__single_upload'] = [
                'name'     => $files['name'][$i],
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];

            $path = self::store('__single_upload', $subdir, $type);
            if ($path !== null) {
                $saved[] = $path;
            }
        }

        unset($_FILES['__single_upload']);
        return $saved;
    }

    /**
     * Elimina un archivo previamente subido de forma segura (evita path traversal).
     */
    public static function delete(?string $relative): void
    {
        if ($relative === null || $relative === '') {
            return;
        }
        $base = realpath((string) config('uploads.dir'));
        $target = realpath((string) config('uploads.dir') . '/' . ltrim($relative, '/'));
        if ($base !== false && $target !== false && str_starts_with($target, $base) && is_file($target)) {
            // No borrar imágenes semilla compartidas si están en seed/
            if (str_contains(str_replace('\\', '/', $relative), 'seed/')) {
                return;
            }
            @unlink($target);
        }
    }
}
