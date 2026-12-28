<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;

final class CustomerController
{
    public function index(): void
    {
        Auth::require();
        Database::ensureSchema();

        $search = trim((string) ($_GET['q'] ?? ''));
        $where = ['1=1'];
        $params = [];

        if ($search !== '') {
            $where[] = '(c.name LIKE :q OR c.phone LIKE :q OR COALESCE(c.email, "") LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }

        $whereSql = implode(' AND ', $where);
        $customers = Database::all(
            "SELECT c.*,
                    COUNT(o.id) AS orders_count,
                    COALESCE(SUM(CASE WHEN o.status != 'cancelled' THEN o.total ELSE 0 END), 0) AS total_spent,
                    MAX(o.created_at) AS last_order_at
             FROM customers c
             LEFT JOIN orders o ON o.customer_id = c.id
             WHERE $whereSql
             GROUP BY c.id
             ORDER BY last_order_at DESC, c.id DESC",
            $params
        );

        view('admin/customers/index', [
            'pageTitle' => 'Clientes',
            'customers' => $customers,
            'search' => $search,
        ], 'admin');
    }

    public function show(string $id): void
    {
        Auth::require();
        Database::ensureSchema();

        $customer = Database::first('SELECT * FROM customers WHERE id = :id', ['id' => (int) $id]);
        if ($customer === null) {
            flash('error', 'Cliente no encontrado.');
            redirect('/admin/customers');
        }

        $orders = Database::all('SELECT * FROM orders WHERE customer_id = :id ORDER BY id DESC', ['id' => (int) $id]);
        $totalSpent = 0.0;
        foreach ($orders as $o) {
            if ($o['status'] !== 'cancelled') {
                $totalSpent += (float) $o['total'];
            }
        }

        view('admin/customers/show', [
            'pageTitle' => 'Cliente: ' . $customer['name'],
            'customer' => $customer,
            'orders' => $orders,
            'totalSpent' => $totalSpent,
        ], 'admin');
    }

    public function update(string $id): void
    {
        Auth::require();
        csrf_verify();
        $customer = Database::first('SELECT * FROM customers WHERE id = :id', ['id' => (int) $id]);
        if ($customer === null) {
            flash('error', 'Cliente no encontrado.');
            redirect('/admin/customers');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '') {
            flash('error', 'El nombre es obligatorio.');
            redirect('/admin/customers/' . (int) $id);
        }

        Database::execute(
            'UPDATE customers SET name = :name, email = :email, default_address = :address, notes = :notes, updated_at = datetime("now", "localtime") WHERE id = :id',
            [
                'name' => $name,
                'email' => trim((string) ($_POST['email'] ?? '')),
                'address' => trim((string) ($_POST['default_address'] ?? '')),
                'notes' => trim((string) ($_POST['notes'] ?? '')),
                'id' => (int) $id,
            ]
        );

        flash('success', 'Datos del cliente actualizados.');
        redirect('/admin/customers/' . (int) $id);
    }
}
