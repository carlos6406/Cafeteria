<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;

final class OrderController
{
    public function index(): void
    {
        Auth::require();
        Database::ensureSchema();

        $status = trim((string) ($_GET['status'] ?? ''));
        $search = trim((string) ($_GET['q'] ?? ''));

        $where = ['1=1'];
        $params = [];

        if ($status !== '' && array_key_exists($status, order_statuses())) {
            $where[] = 'o.status = :status';
            $params['status'] = $status;
        }
        if ($search !== '') {
            $where[] = '(o.code LIKE :q OR o.customer_name LIKE :q OR o.customer_phone LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }

        $whereSql = implode(' AND ', $where);
        $orders = Database::all(
            "SELECT o.*, (SELECT COALESCE(SUM(quantity), 0) FROM order_items oi WHERE oi.order_id = o.id) AS items_count
             FROM orders o
             WHERE $whereSql
             ORDER BY o.id DESC",
            $params
        );

        $countsRaw = Database::all('SELECT status, COUNT(*) AS c FROM orders GROUP BY status');
        $counts = [];
        foreach ($countsRaw as $r) {
            $counts[$r['status']] = (int) $r['c'];
        }

        view('admin/orders/index', [
            'pageTitle' => 'Pedidos',
            'orders' => $orders,
            'status' => $status,
            'search' => $search,
            'counts' => $counts,
            'totalOrders' => array_sum($counts),
        ], 'admin');
    }

    public function show(string $id): void
    {
        Auth::require();
        Database::ensureSchema();

        $order = Database::first('SELECT * FROM orders WHERE id = :id', ['id' => (int) $id]);
        if ($order === null) {
            flash('error', 'Pedido no encontrado.');
            redirect('/admin/orders');
        }

        $items = Database::all('SELECT * FROM order_items WHERE order_id = :id ORDER BY id ASC', ['id' => (int) $id]);
        $history = Database::all('SELECT * FROM order_status_history WHERE order_id = :id ORDER BY id DESC', ['id' => (int) $id]);
        $allowedNext = order_allowed_transitions((string) $order['status'], (string) $order['delivery_method']);

        view('admin/orders/show', [
            'pageTitle' => 'Pedido ' . $order['code'],
            'order' => $order,
            'items' => $items,
            'history' => $history,
            'allowedNext' => $allowedNext,
        ], 'admin');
    }

    public function updateStatus(string $id): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        $order = Database::first('SELECT * FROM orders WHERE id = :id', ['id' => (int) $id]);
        if ($order === null) {
            flash('error', 'Pedido no encontrado.');
            redirect('/admin/orders');
        }

        $nextStatus = trim((string) ($_POST['status'] ?? ''));
        $note = trim((string) ($_POST['note'] ?? ''));
        $allowed = order_allowed_transitions((string) $order['status'], (string) $order['delivery_method']);

        if (!in_array($nextStatus, $allowed, true)) {
            flash('error', 'Transición de estado no permitida desde "' . order_status_label((string) $order['status']) . '" a "' . order_status_label($nextStatus) . '".');
            redirect('/admin/orders/' . (int) $id);
        }

        Database::transaction(static function () use ($id, $nextStatus, $note): void {
            Database::execute(
                'UPDATE orders SET status = :status, updated_at = datetime("now", "localtime") WHERE id = :id',
                ['status' => $nextStatus, 'id' => (int) $id]
            );
            Database::execute(
                'INSERT INTO order_status_history (order_id, status, note) VALUES (:oid, :status, :note)',
                [
                    'oid' => (int) $id,
                    'status' => $nextStatus,
                    'note' => $note !== '' ? $note : 'Estado actualizado desde administración.',
                ]
            );
        });

        flash('success', 'Estado del pedido actualizado a: ' . order_status_label($nextStatus) . '.');
        redirect('/admin/orders/' . (int) $id);
    }

    public function updatePayment(string $id): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        $order = Database::first('SELECT * FROM orders WHERE id = :id', ['id' => (int) $id]);
        if ($order === null) {
            flash('error', 'Pedido no encontrado.');
            redirect('/admin/orders');
        }

        $paymentStatus = trim((string) ($_POST['payment_status'] ?? 'pending'));
        if (!in_array($paymentStatus, ['pending', 'paid', 'refunded'], true)) {
            flash('error', 'Estado de pago inválido.');
            redirect('/admin/orders/' . (int) $id);
        }

        Database::execute(
            'UPDATE orders SET payment_status = :ps, updated_at = datetime("now", "localtime") WHERE id = :id',
            ['ps' => $paymentStatus, 'id' => (int) $id]
        );
        Database::execute(
            'INSERT INTO order_status_history (order_id, status, note) VALUES (:oid, :status, :note)',
            [
                'oid' => (int) $id,
                'status' => (string) $order['status'],
                'note' => 'Estado de pago actualizado a: ' . payment_status_label($paymentStatus) . '.',
            ]
        );

        flash('success', 'Estado de pago actualizado.');
        redirect('/admin/orders/' . (int) $id);
    }
}
