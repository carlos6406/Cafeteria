<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;
use App\Upload;

final class SettingsController
{
    private const KEYS = [
        'brand_name',
        'site_tagline',
        'site_description',
        'contact_address',
        'contact_phone',
        'whatsapp_number',
        'contact_email',
        'instagram_url',
        'facebook_url',
        'tiktok_url',
        'footer_about',
        'footer_note',
        'currency_symbol',
        'currency_code',
        'color_primary',
        'color_accent',
        'color_bg',
        'color_surface',
        'color_ink',
        'map_embed_url',
        'about_badge',
        'about_title',
        'about_story',
        'about_philosophy',
        'about_atmosphere',
        'reservation_notice',
        'whatsapp_greeting',
    ];

    public function index(): void
    {
        Auth::require();
        Database::ensureSchema();

        $settings = [];
        foreach (settings_all() as $row) {
            $settings[$row['key']] = (string) $row['value'];
        }

        view('admin/settings/index', [
            'pageTitle' => 'Configuración del sitio',
            'settings' => $settings,
            'paymentMethods' => enabled_payment_methods(false),
        ], 'admin');
    }

    public function update(): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        foreach (self::KEYS as $key) {
            if (array_key_exists($key, $_POST)) {
                $val = trim((string) $_POST[$key]);
                if (str_starts_with($key, 'color_') && $val !== '' && preg_match('/^#[0-9a-fA-F]{6}$/', $val) !== 1) {
                    continue;
                }
                $this->saveSetting($key, $val);
            }
        }

        // Métodos de pago configurables.
        if (isset($_POST['payment_methods']) && is_array($_POST['payment_methods'])) {
            $methods = [];
            foreach ($_POST['payment_methods'] as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $label = trim((string) ($row['label'] ?? ''));
                $key = slugify(trim((string) ($row['key'] ?? $label)));
                if ($label === '' || $key === '') {
                    continue;
                }
                $methods[] = [
                    'key' => $key,
                    'label' => $label,
                    'instructions' => trim((string) ($row['instructions'] ?? '')),
                    'enabled' => isset($row['enabled']),
                ];
            }
            if (!empty($methods)) {
                $this->saveSetting('payment_methods_json', json_encode($methods, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]');
            }
        }

        // Subida de imágenes (logo, QR, imagen de Nosotros).
        $imageFields = [
            'brand_logo' => 'settings',
            'qr_image' => 'settings',
            'about_image' => 'sections',
        ];
        try {
            foreach ($imageFields as $field => $subdir) {
                $uploaded = Upload::store($field, $subdir, 'image');
                $previous = setting($field);
                if ($uploaded !== null) {
                    if ($previous) {
                        Upload::delete($previous);
                    }
                    $this->saveSetting($field, $uploaded);
                } elseif (!empty($_POST['remove_' . $field]) && $previous) {
                    Upload::delete($previous);
                    $this->saveSetting($field, '');
                }
            }
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/settings');
        }

        flash('success', 'Configuración guardada correctamente.');
        redirect('/admin/settings');
    }

    private function saveSetting(string $key, string $value): void
    {
        Database::execute(
            'INSERT INTO settings (key, value) VALUES (:key, :value)
             ON CONFLICT(key) DO UPDATE SET value = excluded.value',
            ['key' => $key, 'value' => $value]
        );
    }
}
