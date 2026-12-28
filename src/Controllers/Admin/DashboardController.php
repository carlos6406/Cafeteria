<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;

final class DashboardController
{
    public function index(): void
    {
        Auth::require();
        Database::ensureSchema();

        $today = date('Y-m-d');
        $monthStart = date('Y-m-01');

        // Métricas reales obtenidas directamente desde SQLite (sin datos inventados).
        $salesToday = (int) Database::first(
            "SELECT COUNT(*) AS c FROM orders WHERE substr(created_at, 1, 10) = :today AND status != 'cancelled'",
            ['today' => $today]
        )['c'];

        $revenueToday = (float) (Database::first(
            "SELECT COALESCE(SUM(total), 0) AS s FROM orders WHERE substr(created_at, 1, 10) = :today AND status != 'cancelled'",
            ['today' => $today]
        )['s'] ?? 0);

        $revenueMonth = (float) (Database::first(
            "SELECT COALESCE(SUM(total), 0) AS s FROM orders WHERE substr(created_at, 1, 10) >= :month AND status != 'cancelled'",
            ['month' => $monthStart]
        )['s'] ?? 0);

        $ordersTotal = (int) Database::connection()->query('SELECT COUNT(*) FROM orders')->fetchColumn();
        $ordersPending = (int) Database::connection()->query("SELECT COUNT(*) FROM orders WHERE status IN ('pending', 'confirmed', 'preparing', 'ready', 'on_the_way')")->fetchColumn();
        $ordersCompleted = (int) Database::connection()->query("SELECT COUNT(*) FROM orders WHERE status = 'delivered'")->fetchColumn();

        $productsCount = (int) Database::connection()->query('SELECT COUNT(*) FROM products WHERE active = 1')->fetchColumn();
        $categoriesCount = (int) Database::connection()->query('SELECT COUNT(*) FROM categories WHERE active = 1')->fetchColumn();
        $customersCount = (int) Database::connection()->query('SELECT COUNT(*) FROM customers')->fetchColumn();
        $upcomingReservationsCount = (int) Database::first(
            "SELECT COUNT(*) AS c FROM reservations WHERE reservation_date >= :today AND status IN ('pending', 'confirmed')",
            ['today' => $today]
        )['c'];

        $topProducts = Database::all(
            "SELECT oi.product_name, SUM(oi.quantity) AS total_qty, SUM(oi.line_total) AS total_revenue
             FROM order_items oi
             INNER JOIN orders o ON o.id = oi.order_id
             WHERE o.status != 'cancelled'
             GROUP BY oi.product_name
             ORDER BY total_qty DESC, total_revenue DESC
             LIMIT 5"
        );

        $recentOrders = Database::all(
            'SELECT * FROM orders ORDER BY id DESC LIMIT 6'
        );

        $upcomingReservations = Database::all(
            "SELECT * FROM reservations
             WHERE reservation_date >= :today AND status IN ('pending', 'confirmed')
             ORDER BY reservation_date ASC, reservation_time ASC
             LIMIT 5",
            ['today' => $today]
        );

        $lowStockProducts = Database::all(
            'SELECT p.*, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.active = 1 AND p.stock_qty IS NOT NULL AND p.stock_qty <= p.low_stock_threshold
             ORDER BY p.stock_qty ASC, p.name ASC
             LIMIT 6'
        );

        view('admin/dashboard', [
            'pageTitle' => 'Dashboard',
            'stats' => [
                'sales_today' => $salesToday,
                'revenue_today' => $revenueToday,
                'revenue_month' => $revenueMonth,
                'orders_total' => $ordersTotal,
                'orders_pending' => $ordersPending,
                'orders_completed' => $ordersCompleted,
                'products' => $productsCount,
                'categories' => $categoriesCount,
                'customers' => $customersCount,
                'upcoming_reservations' => $upcomingReservationsCount,
            ],
            'topProducts' => $topProducts,
            'recentOrders' => $recentOrders,
            'upcomingReservations' => $upcomingReservations,
            'lowStockProducts' => $lowStockProducts,
        ], 'admin');
    }
}
