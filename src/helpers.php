<?php

declare(strict_types=1);

/**
 * Funciones de apoyo globales — Cafetería Aroma.
 */

use App\Database;

if (!function_exists('config')) {
    function config(string $path, mixed $default = null): mixed
    {
        $config = $GLOBALS['__config'] ?? [];
        foreach (explode('.', $path) as $segment) {
            if (!is_array($config) || !array_key_exists($segment, $config)) {
                return $default;
            }
            $config = $config[$segment];
        }
        return $config;
    }
}

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = '/'): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '#')) {
            return $path;
        }
        if (!str_starts_with($path, '/')) {
            $path = '/' . $path;
        }
        return $path;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }
}

if (!function_exists('json_response')) {
    function json_response(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

if (!function_exists('old')) {
    function old(string $key, string $default = ''): string
    {
        return (string) ($_SESSION['_old'][$key] ?? $default);
    }
}

if (!function_exists('clear_old')) {
    function clear_old(): void
    {
        unset($_SESSION['_old']);
    }
}

if (!function_exists('flash')) {
    function flash(string $key, ?string $message = null): ?string
    {
        if ($message !== null) {
            $_SESSION['_flash'][$key] = $message;
            return null;
        }
        $value = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $value;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('csrf_verify')) {
    function csrf_verify(): void
    {
        $token = $_POST['_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        if (!is_string($token) || $token === '' || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
            if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
                json_response(['ok' => false, 'error' => 'Token CSRF inválido. Recarga la página.'], 419);
            }
            http_response_code(419);
            exit('Token CSRF inválido. Vuelve a intentarlo.');
        }
    }
}

if (!function_exists('setting')) {
    function setting(string $key, string $default = '', bool $refresh = false): string
    {
        static $cache = null;
        if ($cache === null || $refresh) {
            $cache = [];
            try {
                Database::ensureSchema();
                $rows = Database::connection()->query('SELECT key, value FROM settings')->fetchAll();
                foreach ($rows as $row) {
                    $cache[$row['key']] = (string) $row['value'];
                }
            } catch (Throwable) {
                $cache = [];
            }
        }
        return $cache[$key] ?? $default;
    }
}

if (!function_exists('settings_all')) {
    function settings_all(): array
    {
        Database::ensureSchema();
        return Database::connection()->query('SELECT key, value FROM settings')->fetchAll() ?: [];
    }
}

if (!function_exists('currency_symbol')) {
    function currency_symbol(): string
    {
        $sym = trim(setting('currency_symbol', 'Bs'));
        return $sym !== '' ? $sym : 'Bs';
    }
}

if (!function_exists('money')) {
    function money(?float $value, bool $allowZero = false): string
    {
        if ($value === null || (!$allowZero && $value <= 0)) {
            return '';
        }
        return currency_symbol() . ' ' . number_format(max(0.0, $value), 2, ',', '.');
    }
}

if (!function_exists('safe_color')) {
    function safe_color(string $value, string $fallback): string
    {
        return preg_match('/^#[0-9a-fA-F]{6}$/', trim($value)) === 1 ? trim($value) : $fallback;
    }
}

if (!function_exists('slugify')) {
    function slugify(string $text): string
    {
        $text = trim($text);
        $replacements = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u', 'Ñ' => 'n',
        ];
        $text = strtr($text, $replacements);
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
        $text = trim($text, '-');
        return $text !== '' ? $text : 'item-' . bin2hex(random_bytes(3));
    }
}

if (!function_exists('normalize_phone')) {
    function normalize_phone(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?? '';
    }
}

if (!function_exists('whatsapp_link')) {
    function whatsapp_link(?string $message = null): string
    {
        $raw = setting('whatsapp_number', '');
        $digits = preg_replace('/\D+/', '', $raw) ?? '';
        if ($digits === '') {
            return '#contacto';
        }
        $link = 'https://wa.me/' . $digits;
        if ($message !== null && $message !== '') {
            $link .= '?text=' . rawurlencode($message);
        }
        return $link;
    }
}

if (!function_exists('enabled_payment_methods')) {
    /** @return array<int, array{key:string, label:string, instructions:string, enabled:bool}> */
    function enabled_payment_methods(bool $onlyEnabled = true): array
    {
        $defaults = [
            ['key' => 'efectivo', 'label' => 'Efectivo', 'instructions' => 'Paga en caja o al recibir tu pedido.', 'enabled' => true],
            ['key' => 'transferencia', 'label' => 'Transferencia bancaria', 'instructions' => 'Coordina los datos de transferencia por WhatsApp.', 'enabled' => true],
            ['key' => 'qr', 'label' => 'Pago con QR (Yape / Plin)', 'instructions' => 'Escanea el código QR y envía tu comprobante al confirmar.', 'enabled' => true],
        ];
        $raw = setting('payment_methods_json', '');
        $decoded = $raw !== '' ? json_decode($raw, true) : null;
        $list = is_array($decoded) && !empty($decoded) ? $decoded : $defaults;
        if ($onlyEnabled) {
            return array_values(array_filter($list, static fn (array $m): bool => !empty($m['enabled'])));
        }
        return $list;
    }
}

if (!function_exists('payment_method_label')) {
    function payment_method_label(string $key): string
    {
        foreach (enabled_payment_methods(false) as $m) {
            if (($m['key'] ?? '') === $key) {
                return (string) ($m['label'] ?? $key);
            }
        }
        return match ($key) {
            'efectivo' => 'Efectivo',
            'transferencia' => 'Transferencia bancaria',
            'qr' => 'Pago con QR',
            'tarjeta' => 'Tarjeta (POS en tienda)',
            default => ucfirst($key),
        };
    }
}

if (!function_exists('delivery_method_label')) {
    function delivery_method_label(string $method): string
    {
        return match ($method) {
            'dine_in'  => 'Consumir en el local',
            'pickup'   => 'Recoger en cafetería',
            'delivery' => 'Delivery',
            default    => ucfirst($method),
        };
    }
}

if (!function_exists('order_statuses')) {
    /** @return array<string, string> */
    function order_statuses(): array
    {
        return [
            'pending'    => 'Pendiente',
            'confirmed'  => 'Confirmado',
            'preparing'  => 'En preparación',
            'ready'      => 'Listo para recoger',
            'on_the_way' => 'En camino',
            'delivered'  => 'Entregado',
            'cancelled'  => 'Cancelado',
        ];
    }
}

if (!function_exists('order_status_label')) {
    function order_status_label(string $status): string
    {
        return order_statuses()[$status] ?? ucfirst($status);
    }
}

if (!function_exists('order_status_badge')) {
    function order_status_badge(string $status): string
    {
        return match ($status) {
            'pending'    => 'bg-amber-100 text-amber-800 border-amber-200',
            'confirmed'  => 'bg-sky-100 text-sky-800 border-sky-200',
            'preparing'  => 'bg-orange-100 text-orange-800 border-orange-200',
            'ready'      => 'bg-teal-100 text-teal-800 border-teal-200',
            'on_the_way' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            'delivered'  => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'cancelled'  => 'bg-red-100 text-red-800 border-red-200',
            default      => 'bg-stone-100 text-stone-700 border-stone-200',
        };
    }
}

if (!function_exists('order_allowed_transitions')) {
    /**
     * Define las transiciones válidas según el flujo real de preparación y entrega.
     *
     * @return array<int, string>
     */
    function order_allowed_transitions(string $currentStatus, string $deliveryMethod = 'pickup'): array
    {
        return match ($currentStatus) {
            'pending'    => ['confirmed', 'preparing', 'cancelled'],
            'confirmed'  => ['preparing', 'cancelled'],
            'preparing'  => $deliveryMethod === 'delivery'
                ? ['on_the_way', 'ready', 'cancelled']
                : ['ready', 'delivered', 'cancelled'],
            'ready'      => $deliveryMethod === 'delivery'
                ? ['on_the_way', 'delivered', 'cancelled']
                : ['delivered', 'cancelled'],
            'on_the_way' => ['delivered', 'cancelled'],
            'delivered'  => [],
            'cancelled'  => [],
            default      => [],
        };
    }
}

if (!function_exists('payment_status_label')) {
    function payment_status_label(string $status): string
    {
        return match ($status) {
            'pending'  => 'Pendiente',
            'paid'     => 'Pagado',
            'refunded' => 'Reembolsado',
            default    => ucfirst($status),
        };
    }
}

if (!function_exists('payment_status_badge')) {
    function payment_status_badge(string $status): string
    {
        return match ($status) {
            'pending'  => 'bg-amber-100 text-amber-800 border-amber-200',
            'paid'     => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'refunded' => 'bg-stone-200 text-stone-700 border-stone-300',
            default    => 'bg-stone-100 text-stone-700 border-stone-200',
        };
    }
}

if (!function_exists('reservation_statuses')) {
    /** @return array<string, string> */
    function reservation_statuses(): array
    {
        return [
            'pending'   => 'Pendiente',
            'confirmed' => 'Confirmada',
            'attended'  => 'Atendida',
            'cancelled' => 'Cancelada',
        ];
    }
}

if (!function_exists('reservation_status_label')) {
    function reservation_status_label(string $status): string
    {
        return reservation_statuses()[$status] ?? ucfirst($status);
    }
}

if (!function_exists('reservation_status_badge')) {
    function reservation_status_badge(string $status): string
    {
        return match ($status) {
            'pending'   => 'bg-amber-100 text-amber-800 border-amber-200',
            'confirmed' => 'bg-sky-100 text-sky-800 border-sky-200',
            'attended'  => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'cancelled' => 'bg-red-100 text-red-800 border-red-200',
            default     => 'bg-stone-100 text-stone-700 border-stone-200',
        };
    }
}

if (!function_exists('business_hours_all')) {
    function business_hours_all(): array
    {
        try {
            Database::ensureSchema();
            return Database::all('SELECT * FROM business_hours ORDER BY sort ASC, day_of_week ASC');
        } catch (Throwable) {
            return [];
        }
    }
}

if (!function_exists('is_promotion_active')) {
    function is_promotion_active(array $promo): bool
    {
        if (empty($promo['active'])) {
            return false;
        }
        $today = date('Y-m-d');
        if (!empty($promo['starts_at']) && $today < substr((string) $promo['starts_at'], 0, 10)) {
            return false;
        }
        if (!empty($promo['ends_at']) && $today > substr((string) $promo['ends_at'], 0, 10)) {
            return false;
        }
        return true;
    }
}

if (!function_exists('view')) {
    function view(string $template, array $data = [], string $layout = 'public'): void
    {
        $data['__template'] = $template;
        extract($data, EXTR_SKIP);
        $templatePath = BASE_PATH . '/views/' . $template . '.php';
        if (!is_file($templatePath)) {
            throw new RuntimeException("Vista no encontrada: $template");
        }
        $layoutPath = BASE_PATH . '/views/layouts/' . $layout . '.php';
        require $layoutPath;
    }
}

if (!function_exists('render_partial')) {
    function render_partial(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require BASE_PATH . '/views/' . $template . '.php';
    }
}

if (!function_exists('is_active')) {
    function is_active(string $path): bool
    {
        $current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $current = rtrim($current, '/') ?: '/';
        $path = rtrim($path, '/') ?: '/';
        return $current === $path || ($path !== '/' && str_starts_with($current, $path));
    }
}

if (!function_exists('upload_path')) {
    function upload_path(string $relative): string
    {
        if (str_starts_with($relative, 'http://') || str_starts_with($relative, 'https://') || str_starts_with($relative, '/')) {
            return $relative;
        }
        return config('uploads.url_base') . '/' . ltrim($relative, '/');
    }
}

if (!function_exists('safe_embed_url')) {
    function safe_embed_url(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }
        if (preg_match('#^https://(www\.google\.com/maps|maps\.google\.com|www\.openstreetmap\.org)#i', $url) === 1) {
            return $url;
        }
        return '';
    }
}

if (!function_exists('format_date_es')) {
    function format_date_es(?string $datetime, bool $withTime = true): string
    {
        if (!$datetime) {
            return '—';
        }
        $ts = strtotime($datetime);
        if ($ts === false) {
            return $datetime;
        }
        return date($withTime ? 'd/m/Y H:i' : 'd/m/Y', $ts);
    }
}

if (!function_exists('icon')) {
    function icon(string $name, string $class = 'h-5 w-5'): string
    {
        $paths = [
            'coffee' => '<path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/><line x1="6" y1="2" x2="6" y2="4"/><line x1="10" y1="2" x2="10" y2="4"/><line x1="14" y1="2" x2="14" y2="4"/>',
            'sparkles' => '<path d="M12 3l1.9 4.6L18.5 9.5l-4.6 1.9L12 16l-1.9-4.6L5.5 9.5l4.6-1.9L12 3z"/><path d="M19 15l.9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15z"/>',
            'home' => '<path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9 21v-6h6v6"/>',
            'bag' => '<path d="M6 8h12l-1 13H7L6 8z"/><path d="M9 8a3 3 0 0 1 6 0"/>',
            'receipt' => '<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8M8 11h8M8 15h5"/>',
            'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
            'tag' => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>',
            'layers' => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
            'clock' => '<circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/>',
            'whatsapp' => '<path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20l1.1-5.4A8.5 8.5 0 1 1 21 11.5z"/><path d="M8.5 8.8c0 3.2 2.5 5.7 5.7 5.7.7 0 1.3-.6 1.3-1.3l-1.9-.9-.9.9a5.2 5.2 0 0 1-2-2l.9-.9-.9-1.9c-.7 0-1.4.6-1.4 1.3z"/>',
            'tiktok' => '<path d="M15 4c.5 2.3 2 3.8 4.3 4.1v3c-1.6 0-3.1-.5-4.4-1.4v5.6a5.8 5.8 0 1 1-5.8-5.8c.3 0 .6 0 .9.1v3a2.8 2.8 0 1 0 2 2.7V4H15z"/>',
            'facebook' => '<path d="M14 8.5V6.7c0-.7.5-1.2 1.2-1.2H17V2.5h-2.3C11.8 2.5 10.5 4 10.5 6.2v2.3H8v3h2.5V21H14v-9.5h2.3l.5-3H14z"/>',
            'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/>',
            'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5l8.5 6 8.5-6"/>',
            'phone' => '<path d="M6.5 3.5h3l1.5 4-2 1.5a12 12 0 0 0 6 6l1.5-2 4 1.5v3a2 2 0 0 1-2 2A16.5 16.5 0 0 1 4.5 5.5a2 2 0 0 1 2-2z"/>',
            'pin' => '<path d="M12 21s7-6 7-11a7 7 0 1 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
            'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'close' => '<path d="M6 6l12 12M18 6L6 18"/>',
            'arrow-right' => '<path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>',
            'arrow-left' => '<path d="M19 12H5"/><path d="M11 6l-6 6 6 6"/>',
            'calendar' => '<rect x="3.5" y="5" width="17" height="16" rx="2"/><path d="M3.5 9.5h17M8 3v4M16 3v4"/>',
            'check' => '<path d="M5 12.5l4.5 4.5L19 7"/>',
            'check-circle' => '<circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.5 2.5 4.5-5"/>',
            'alert' => '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
            'chevron' => '<path d="M9 6l6 6-6 6"/>',
            'trash' => '<path d="M4 7h16"/><path d="M9 7V5h6v2"/><path d="M6 7l1 13h10l1-13"/><path d="M10 11v5M14 11v5"/>',
            'plus' => '<path d="M12 5v14M5 12h14"/>',
            'minus' => '<path d="M5 12h14"/>',
            'edit' => '<path d="M4 20h4l10-10-4-4L4 16v4z"/><path d="M13.5 6.5l4 4"/>',
            'eye' => '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/>',
            'logout' => '<path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 12h10"/><path d="M15 8l4 4-4 4"/>',
            'dashboard' => '<rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>',
            'image' => '<rect x="3.5" y="4.5" width="17" height="15" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="M4.5 17l4.5-4.5L13 17l3-3 3.5 3.5"/>',
            'settings' => '<circle cx="12" cy="12" r="3"/><path d="M12 2.5v3M12 18.5v3M4.2 7l2.6 1.5M17.2 15.5l2.6 1.5M4.2 17l2.6-1.5M17.2 8.5l2.6-1.5"/>',
            'sliders' => '<line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/>',
            'video' => '<rect x="3" y="5" width="13" height="14" rx="2.5"/><path d="M16 10l5-3v10l-5-3"/>',
            'store' => '<path d="M4 9l1-4h14l1 4"/><path d="M4 9h16v11H4z"/>',
            'star' => '<path d="M12 3.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9 6.8 19.6l1-5.8L3.5 9.7l5.9-.9L12 3.5z"/>',
            'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
            'download' => '<path d="M12 3v12"/><path d="M7 10l5 5 5-5"/><path d="M4 20h16"/>',
            'qr' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM18 18h3v3h-3zM14 20h2M20 14v2"/>',
            'user' => '<circle cx="12" cy="8" r="4"/><path d="M5 20a7 7 0 0 1 14 0"/>',
            'truck' => '<rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
            'trending' => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
            'dollar' => '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
            'heart' => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
            'external' => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
            'utensils' => '<path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>',
            'copy' => '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
        ];
        $path = $paths[$name] ?? $paths['star'];
        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="' . e($class) . '" aria-hidden="true">' . $path . '</svg>';
    }
}
