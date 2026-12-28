<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

/**
 * Lógica de negocio para pedidos: validación de carrito, promociones,
 * deduplicación de clientes, control de stock y creación atómica en SQLite.
 */
final class OrderService
{
    public static function generateCode(): string
    {
        $prefix = strtoupper(preg_replace('/[^A-Z]/i', '', substr(setting('brand_name', 'ARM'), 0, 3)) ?: 'ARM');
        return $prefix . '-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
    }

    /**
     * Valida y enriquece un listado de items [{id, qty}] contra la base de datos real.
     *
     * @return array{items: array<int, array<string, mixed>>, subtotal: float, warnings: array<int, string>}
     */
    public static function validateCartItems(array $rawItems): array
    {
        $items = [];
        $warnings = [];
        $subtotal = 0.0;

        $requestedByProduct = [];
        foreach ($rawItems as $raw) {
            if (!is_array($raw)) {
                continue;
            }
            $id = (int) ($raw['id'] ?? 0);
            $qty = max(1, min(99, (int) ($raw['qty'] ?? 1)));
            if ($id <= 0) {
                continue;
            }
            $requestedByProduct[$id] = ($requestedByProduct[$id] ?? 0) + $qty;
        }

        if (empty($requestedByProduct)) {
            return ['items' => [], 'subtotal' => 0.0, 'warnings' => []];
        }

        $placeholders = implode(',', array_fill(0, count($requestedByProduct), '?'));
        $rows = Database::all(
            "SELECT p.*, c.name AS category_name,
                    (SELECT path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC, pi.sort ASC, pi.id ASC LIMIT 1) AS image
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.id IN ($placeholders)",
            array_keys($requestedByProduct)
        );

        $byId = [];
        foreach ($rows as $row) {
            $byId[(int) $row['id']] = $row;
        }

        foreach ($requestedByProduct as $productId => $qty) {
            $product = $byId[$productId] ?? null;
            if ($product === null) {
                $warnings[] = 'Un producto de tu carrito ya no está disponible y fue omitido.';
                continue;
            }

            $active = (int) $product['active'] === 1;
            $inStock = (int) $product['in_stock'] === 1;
            $stockQty = $product['stock_qty'] !== null ? (int) $product['stock_qty'] : null;

            $available = $active && $inStock && ($stockQty === null || $stockQty > 0);
            $finalQty = $qty;
            if ($available && $stockQty !== null && $qty > $stockQty) {
                $finalQty = $stockQty;
                $warnings[] = 'Ajustamos "' . $product['name'] . '" a ' . $stockQty . ' unidad(es) disponibles.';
            }

            $price = round((float) $product['price'], 2);
            $lineTotal = $available ? round($price * $finalQty, 2) : 0.0;
            if ($available) {
                $subtotal += $lineTotal;
            } else {
                $warnings[] = '"' . $product['name'] . '" está agotado o no disponible actualmente.';
            }

            $items[] = [
                'id' => $productId,
                'name' => (string) $product['name'],
                'category_name' => (string) ($product['category_name'] ?? ''),
                'price' => $price,
                'qty' => $finalQty,
                'line_total' => $lineTotal,
                'available' => $available,
                'stock_qty' => $stockQty,
                'image' => !empty($product['image']) ? upload_path((string) $product['image']) : '',
                'url' => url('/menu/' . $productId),
            ];
        }

        return [
            'items' => $items,
            'subtotal' => round($subtotal, 2),
            'warnings' => $warnings,
        ];
    }

    /**
     * Evalúa un código de promoción contra un subtotal real.
     *
     * @return array{ok:bool, discount:float, promotion:?array, message:string}
     */
    public static function evaluatePromoCode(string $code, float $subtotal): array
    {
        $clean = strtoupper(trim($code));
        if ($clean === '') {
            return ['ok' => false, 'discount' => 0.0, 'promotion' => null, 'message' => 'Ingresa un código promocional.'];
        }

        $promo = Database::first(
            'SELECT * FROM promotions WHERE UPPER(TRIM(COALESCE(code, ""))) = :code LIMIT 1',
            ['code' => $clean]
        );

        if ($promo === null || !is_promotion_active($promo)) {
            return ['ok' => false, 'discount' => 0.0, 'promotion' => null, 'message' => 'El código promocional no existe o no está vigente.'];
        }

        $discount = 0.0;
        if ($promo['promo_type'] === 'percentage') {
            $pct = max(0.0, min(100.0, (float) $promo['discount_value']));
            $discount = round($subtotal * ($pct / 100.0), 2);
        } elseif ($promo['promo_type'] === 'fixed') {
            $discount = round(min($subtotal, max(0.0, (float) $promo['discount_value'])), 2);
        } elseif ($promo['promo_type'] === 'combo') {
            $discount = round(min($subtotal, max(0.0, (float) $promo['discount_value'])), 2);
        }

        if ($discount <= 0) {
            return ['ok' => false, 'discount' => 0.0, 'promotion' => null, 'message' => 'Esta promoción no aplica un descuento por código.'];
        }

        return [
            'ok' => true,
            'discount' => $discount,
            'promotion' => $promo,
            'message' => 'Promoción aplicada: ' . $promo['title'],
        ];
    }

    /**
     * Crea un pedido completo en SQLite dentro de una transacción segura.
     */
    public static function createOrder(array $customerData, array $rawItems, string $promoCode = ''): array
    {
        $name = trim((string) ($customerData['name'] ?? ''));
        $phone = trim((string) ($customerData['phone'] ?? ''));
        $phoneNormalized = normalize_phone($phone);
        $email = trim((string) ($customerData['email'] ?? ''));
        $deliveryMethod = (string) ($customerData['delivery_method'] ?? 'pickup');
        $address = trim((string) ($customerData['delivery_address'] ?? ''));
        $paymentMethod = trim((string) ($customerData['payment_method'] ?? 'efectivo'));
        $notes = trim((string) ($customerData['notes'] ?? ''));

        if ($name === '' || mb_strlen($name) < 2) {
            throw new RuntimeException('Ingresa tu nombre completo.');
        }
        if ($phoneNormalized === '' || strlen($phoneNormalized) < 6) {
            throw new RuntimeException('Ingresa un número de teléfono válido.');
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('El correo electrónico no es válido.');
        }
        if (!in_array($deliveryMethod, ['dine_in', 'pickup', 'delivery'], true)) {
            throw new RuntimeException('Selecciona un método de entrega válido.');
        }
        if ($deliveryMethod === 'delivery' && $address === '') {
            throw new RuntimeException('Indica la dirección para el delivery.');
        }

        $enabledMethods = array_column(enabled_payment_methods(true), 'key');
        if (!empty($enabledMethods) && !in_array($paymentMethod, $enabledMethods, true)) {
            $paymentMethod = $enabledMethods[0];
        }

        return Database::transaction(static function () use (
            $name, $phone, $phoneNormalized, $email, $deliveryMethod, $address, $paymentMethod, $notes, $rawItems, $promoCode
        ): array {
            $validated = self::validateCartItems($rawItems);
            $availableItems = array_values(array_filter($validated['items'], static fn (array $i): bool => $i['available']));

            if (empty($availableItems)) {
                throw new RuntimeException('Tu carrito no tiene productos disponibles para realizar el pedido.');
            }

            // Re-verificar stock dentro de la transacción y descontar cuando corresponda.
            foreach ($availableItems as $item) {
                if ($item['stock_qty'] !== null) {
                    $fresh = Database::first('SELECT stock_qty, in_stock, name FROM products WHERE id = :id', ['id' => $item['id']]);
                    if (!$fresh || (int) $fresh['in_stock'] !== 1 || (int) $fresh['stock_qty'] < $item['qty']) {
                        throw new RuntimeException('Stock insuficiente para "' . ($fresh['name'] ?? $item['name']) . '".');
                    }
                    $newStock = (int) $fresh['stock_qty'] - (int) $item['qty'];
                    Database::execute(
                        'UPDATE products SET stock_qty = :qty, in_stock = :in_stock, updated_at = datetime("now", "localtime") WHERE id = :id',
                        ['qty' => $newStock, 'in_stock' => $newStock > 0 ? 1 : 0, 'id' => $item['id']]
                    );
                }
            }

            $subtotal = $validated['subtotal'];
            $discount = 0.0;
            $promotionId = null;
            $appliedCode = '';

            if (trim($promoCode) !== '') {
                $eval = self::evaluatePromoCode($promoCode, $subtotal);
                if ($eval['ok'] && $eval['promotion']) {
                    $discount = $eval['discount'];
                    $promotionId = (int) $eval['promotion']['id'];
                    $appliedCode = strtoupper(trim($promoCode));
                }
            }

            $total = max(0.0, round($subtotal - $discount, 2));

            // Deduplicación de cliente por teléfono normalizado.
            $existingCustomer = Database::first(
                "SELECT * FROM customers WHERE REPLACE(REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '+', ''), '(', '') LIKE :p OR phone = :raw LIMIT 1",
                ['p' => '%' . substr($phoneNormalized, -8), 'raw' => $phone]
            );
            // Comparación exacta sobre teléfono normalizado para mayor precisión.
            if ($existingCustomer && normalize_phone((string) $existingCustomer['phone']) !== $phoneNormalized) {
                $existingCustomer = Database::first('SELECT * FROM customers WHERE phone = :phone LIMIT 1', ['phone' => $phoneNormalized]);
            }

            if ($existingCustomer) {
                $customerId = (int) $existingCustomer['id'];
                Database::execute(
                    'UPDATE customers SET name = :name, email = CASE WHEN :email != "" THEN :email ELSE email END,
                     default_address = CASE WHEN :address != "" THEN :address ELSE default_address END,
                     updated_at = datetime("now", "localtime") WHERE id = :id',
                    ['name' => $name, 'email' => $email, 'address' => $address, 'id' => $customerId]
                );
            } else {
                Database::execute(
                    'INSERT INTO customers (name, phone, email, default_address) VALUES (:name, :phone, :email, :address)',
                    ['name' => $name, 'phone' => $phoneNormalized, 'email' => $email, 'address' => $address]
                );
                $customerId = Database::lastId();
            }

            // Genera código único de pedido.
            $code = self::generateCode();
            while (Database::first('SELECT id FROM orders WHERE code = :code', ['code' => $code]) !== null) {
                $code = self::generateCode();
            }

            Database::execute(
                'INSERT INTO orders (code, customer_id, customer_name, customer_phone, customer_email, delivery_method, delivery_address, payment_method, payment_status, status, subtotal, discount, total, promotion_id, promotion_code, notes)
                 VALUES (:code, :customer_id, :name, :phone, :email, :delivery, :address, :payment, "pending", "pending", :subtotal, :discount, :total, :promo_id, :promo_code, :notes)',
                [
                    'code' => $code,
                    'customer_id' => $customerId,
                    'name' => $name,
                    'phone' => $phoneNormalized,
                    'email' => $email,
                    'delivery' => $deliveryMethod,
                    'address' => $deliveryMethod === 'delivery' ? $address : '',
                    'payment' => $paymentMethod,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'total' => $total,
                    'promo_id' => $promotionId,
                    'promo_code' => $appliedCode,
                    'notes' => $notes,
                ]
            );
            $orderId = Database::lastId();

            foreach ($availableItems as $item) {
                Database::execute(
                    'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total)
                     VALUES (:order_id, :product_id, :name, :price, :qty, :line_total)',
                    [
                        'order_id' => $orderId,
                        'product_id' => $item['id'],
                        'name' => $item['name'],
                        'price' => $item['price'],
                        'qty' => $item['qty'],
                        'line_total' => $item['line_total'],
                    ]
                );
            }

            Database::execute(
                'INSERT INTO order_status_history (order_id, status, note) VALUES (:order_id, "pending", "Pedido registrado desde la web.")',
                ['order_id' => $orderId]
            );

            return [
                'id' => $orderId,
                'code' => $code,
                'total' => $total,
                'subtotal' => $subtotal,
                'discount' => $discount,
            ];
        });
    }
}
