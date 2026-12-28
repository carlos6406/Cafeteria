<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class PromotionController
{
    public function index(): void
    {
        Database::ensureSchema();
        $today = date('Y-m-d');

        $promotions = Database::all(
            'SELECT * FROM promotions
             WHERE active = 1
               AND (starts_at IS NULL OR starts_at = "" OR starts_at <= :today)
               AND (ends_at IS NULL OR ends_at = "" OR ends_at >= :today)
             ORDER BY featured DESC, sort ASC, id DESC',
            ['today' => $today]
        );

        foreach ($promotions as &$promo) {
            $promo['items'] = Database::all(
                'SELECT pp.quantity, p.id, p.name, p.price, p.in_stock, p.active,
                        (SELECT path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC, pi.sort ASC, pi.id ASC LIMIT 1) AS image
                 FROM promotion_products pp
                 INNER JOIN products p ON p.id = pp.product_id
                 WHERE pp.promotion_id = :id',
                ['id' => (int) $promo['id']]
            );
        }
        unset($promo);

        view('promotions/index', [
            'pageTitle' => 'Promociones y Combos — ' . setting('brand_name'),
            'promotions' => $promotions,
        ]);
    }
}
