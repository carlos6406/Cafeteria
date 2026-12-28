<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use App\OrderService;

final class CheckoutController
{
    public function index(): void
    {
        Database::ensureSchema();
        $paymentMethods = enabled_payment_methods(true);
        $error = flash('checkout_error');

        view('checkout/index', [
            'pageTitle' => 'Finalizar pedido — ' . setting('brand_name'),
            'paymentMethods' => $paymentMethods,
            'error' => $error,
        ]);
    }

    public function store(): void
    {
        csrf_verify();
        Database::ensureSchema();

        $rawCart = (string) ($_POST['cart_json'] ?? '[]');
        $cartItems = json_decode($rawCart, true);
        if (!is_array($cartItems)) {
            $cartItems = [];
        }

        $_SESSION['_old'] = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'delivery_method' => trim((string) ($_POST['delivery_method'] ?? 'pickup')),
            'delivery_address' => trim((string) ($_POST['delivery_address'] ?? '')),
            'payment_method' => trim((string) ($_POST['payment_method'] ?? 'efectivo')),
            'notes' => trim((string) ($_POST['notes'] ?? '')),
            'promo_code' => trim((string) ($_POST['promo_code'] ?? '')),
        ];

        try {
            $result = OrderService::createOrder(
                [
                    'name' => $_POST['name'] ?? '',
                    'phone' => $_POST['phone'] ?? '',
                    'email' => $_POST['email'] ?? '',
                    'delivery_method' => $_POST['delivery_method'] ?? 'pickup',
                    'delivery_address' => $_POST['delivery_address'] ?? '',
                    'payment_method' => $_POST['payment_method'] ?? 'efectivo',
                    'notes' => $_POST['notes'] ?? '',
                ],
                $cartItems,
                (string) ($_POST['promo_code'] ?? '')
            );
        } catch (\RuntimeException $e) {
            flash('checkout_error', $e->getMessage());
            redirect('/checkout');
        }

        clear_old();
        $_SESSION['last_order_code'] = $result['code'];
        flash('order_created', '¡Tu pedido fue registrado con éxito!');
        redirect('/pedido/' . rawurlencode($result['code']));
    }

    public function track(string $code): void
    {
        Database::ensureSchema();
        $cleanCode = strtoupper(trim($code));

        $order = Database::first('SELECT * FROM orders WHERE UPPER(code) = :code', ['code' => $cleanCode]);
        if ($order === null) {
            http_response_code(404);
            view('errors/404', ['pageTitle' => 'Pedido no encontrado'], 'public');
            return;
        }

        $items = Database::all('SELECT * FROM order_items WHERE order_id = :id ORDER BY id ASC', ['id' => (int) $order['id']]);
        $history = Database::all('SELECT * FROM order_status_history WHERE order_id = :id ORDER BY id ASC', ['id' => (int) $order['id']]);
        $created = flash('order_created');
        $clearCart = isset($_SESSION['last_order_code']) && strtoupper((string) $_SESSION['last_order_code']) === $cleanCode;
        if ($clearCart) {
            unset($_SESSION['last_order_code']);
        }

        view('checkout/track', [
            'pageTitle' => 'Pedido ' . $order['code'] . ' — ' . setting('brand_name'),
            'order' => $order,
            'items' => $items,
            'history' => $history,
            'created' => $created,
            'clearCart' => $clearCart,
        ]);
    }
}
