<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class MenuController
{
    public function index(): void
    {
        Database::ensureSchema();

        $search = trim((string) ($_GET['q'] ?? ''));
        $catSlug = trim((string) ($_GET['categoria'] ?? ''));
        $sort = trim((string) ($_GET['orden'] ?? 'destacados'));

        $categories = Database::all(
            'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.active = 1) AS products_count
             FROM categories c
             WHERE c.active = 1
             ORDER BY c.sort ASC, c.name ASC'
        );

        $activeCategory = null;
        $where = ['p.active = 1'];
        $params = [];

        if ($catSlug !== '') {
            $activeCategory = Database::first('SELECT * FROM categories WHERE slug = :slug AND active = 1', ['slug' => $catSlug]);
            if ($activeCategory) {
                $where[] = 'p.category_id = :cat_id';
                $params['cat_id'] = (int) $activeCategory['id'];
            }
        }

        if ($search !== '') {
            $where[] = '(p.name LIKE :q OR COALESCE(p.description, "") LIKE :q OR COALESCE(c.name, "") LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }

        $orderSql = match ($sort) {
            'precio_asc'  => 'p.in_stock DESC, p.price ASC, p.name ASC',
            'precio_desc' => 'p.in_stock DESC, p.price DESC, p.name ASC',
            'nombre'      => 'p.in_stock DESC, p.name ASC',
            default       => 'p.in_stock DESC, p.featured DESC, p.sort ASC, p.id DESC',
        };

        $whereSql = implode(' AND ', $where);
        $products = Database::all(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                    (SELECT path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC, pi.sort ASC, pi.id ASC LIMIT 1) AS image
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE $whereSql
             ORDER BY $orderSql",
            $params
        );

        $totalAll = (int) Database::connection()->query('SELECT COUNT(*) FROM products WHERE active = 1')->fetchColumn();

        view('menu/index', [
            'pageTitle' => ($activeCategory ? $activeCategory['name'] . ' — ' : 'Nuestro Menú — ') . setting('brand_name'),
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'products' => $products,
            'totalAll' => $totalAll,
            'search' => $search,
            'catSlug' => $catSlug,
            'sort' => $sort,
        ]);
    }

    public function show(string $id): void
    {
        Database::ensureSchema();

        $product = Database::first(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.id = :id AND p.active = 1',
            ['id' => (int) $id]
        );

        if ($product === null) {
            http_response_code(404);
            view('errors/404', ['pageTitle' => 'Producto no encontrado'], 'public');
            return;
        }

        $images = Database::all(
            'SELECT * FROM product_images WHERE product_id = :id ORDER BY is_primary DESC, sort ASC, id ASC',
            ['id' => (int) $id]
        );

        $related = Database::all(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                    (SELECT path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC, pi.sort ASC, pi.id ASC LIMIT 1) AS image
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.active = 1 AND p.id != :id
             ORDER BY CASE WHEN p.category_id = :cat_id THEN 0 ELSE 1 END, p.in_stock DESC, p.featured DESC, p.id DESC
             LIMIT 4',
            ['id' => (int) $id, 'cat_id' => (int) ($product['category_id'] ?? 0)]
        );

        view('menu/show', [
            'pageTitle' => $product['name'] . ' — ' . setting('brand_name'),
            'product' => $product,
            'images' => $images,
            'related' => $related,
        ]);
    }
}
