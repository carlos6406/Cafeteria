<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class HomeController
{
    public function index(): void
    {
        Database::ensureSchema();

        $hero = Database::first(
            "SELECT * FROM banners WHERE kind = 'hero' AND active = 1 ORDER BY sort ASC, id ASC LIMIT 1"
        );
        $aboutBanner = Database::first(
            "SELECT * FROM banners WHERE kind = 'about' AND active = 1 ORDER BY sort ASC, id ASC LIMIT 1"
        );

        $categories = Database::all(
            'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.active = 1) AS products_count
             FROM categories c
             WHERE c.active = 1
             ORDER BY c.sort ASC, c.name ASC'
        );

        $featuredProducts = Database::all(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                    (SELECT path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC, pi.sort ASC, pi.id ASC LIMIT 1) AS image
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.active = 1 AND p.featured = 1
             ORDER BY p.in_stock DESC, p.sort ASC, p.id DESC'
        );

        if (empty($featuredProducts)) {
            $featuredProducts = Database::all(
                'SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                        (SELECT path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC, pi.sort ASC, pi.id ASC LIMIT 1) AS image
                 FROM products p
                 LEFT JOIN categories c ON c.id = p.category_id
                 WHERE p.active = 1
                 ORDER BY p.in_stock DESC, p.sort ASC, p.id DESC
                 LIMIT 12'
            );
        }

        $today = date('Y-m-d');
        $promotions = Database::all(
            'SELECT * FROM promotions
             WHERE active = 1
               AND (starts_at IS NULL OR starts_at = "" OR starts_at <= :today)
               AND (ends_at IS NULL OR ends_at = "" OR ends_at >= :today)
             ORDER BY featured DESC, sort ASC, id DESC
             LIMIT 3',
            ['today' => $today]
        );

        $hours = business_hours_all();

        view('home', [
            'pageTitle' => setting('brand_name', config('app.name')) . ' — ' . setting('site_tagline', 'Café de especialidad'),
            'hero' => $hero,
            'aboutBanner' => $aboutBanner,
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'promotions' => $promotions,
            'hours' => $hours,
        ]);
    }
}
