<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;
use App\Upload;

final class PromotionController
{
    public function index(): void
    {
        Auth::require();
        Database::ensureSchema();

        $promotions = Database::all(
            'SELECT pr.*, (SELECT COUNT(*) FROM promotion_products pp WHERE pp.promotion_id = pr.id) AS products_count
             FROM promotions pr
             ORDER BY pr.sort ASC, pr.id DESC'
        );

        view('admin/promotions/index', [
            'pageTitle' => 'Promociones y combos',
            'promotions' => $promotions,
        ], 'admin');
    }

    public function create(): void
    {
        Auth::require();
        Database::ensureSchema();
        $products = Database::all('SELECT id, name, price FROM products ORDER BY name ASC');

        view('admin/promotions/form', [
            'pageTitle' => 'Nueva promoción',
            'promotion' => null,
            'selectedProducts' => [],
            'products' => $products,
            'action' => '/admin/promotions',
        ], 'admin');
    }

    public function store(): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title === '') {
            flash('error', 'El título de la promoción es obligatorio.');
            redirect('/admin/promotions/create');
        }

        $type = in_array($_POST['promo_type'] ?? '', ['combo', 'percentage', 'fixed'], true) ? (string) $_POST['promo_type'] : 'combo';
        $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
        $code = $code !== '' ? $code : null;

        try {
            $image = Upload::store('image', 'promotions', 'image');
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/promotions/create');
        }

        Database::execute(
            'INSERT INTO promotions (title, slug, description, promo_type, discount_value, combo_price, code, image, starts_at, ends_at, active, featured, sort)
             VALUES (:title, :slug, :desc, :type, :disc, :combo, :code, :image, :starts, :ends, :active, :featured, :sort)',
            [
                'title' => $title,
                'slug' => $this->uniqueSlug(slugify($title)),
                'desc' => trim((string) ($_POST['description'] ?? '')),
                'type' => $type,
                'disc' => max(0.0, (float) str_replace(',', '.', (string) ($_POST['discount_value'] ?? 0))),
                'combo' => trim((string) ($_POST['combo_price'] ?? '')) !== '' ? max(0.0, (float) str_replace(',', '.', (string) $_POST['combo_price'])) : null,
                'code' => $code,
                'image' => $image,
                'starts' => trim((string) ($_POST['starts_at'] ?? '')) ?: null,
                'ends' => trim((string) ($_POST['ends_at'] ?? '')) ?: null,
                'active' => isset($_POST['active']) ? 1 : 0,
                'featured' => isset($_POST['featured']) ? 1 : 0,
                'sort' => (int) ($_POST['sort'] ?? 0),
            ]
        );
        $promoId = Database::lastId();
        $this->syncProducts($promoId, $_POST['product_ids'] ?? []);

        flash('success', 'Promoción creada correctamente.');
        redirect('/admin/promotions');
    }

    public function edit(string $id): void
    {
        Auth::require();
        Database::ensureSchema();
        $promotion = Database::first('SELECT * FROM promotions WHERE id = :id', ['id' => (int) $id]);
        if ($promotion === null) {
            flash('error', 'Promoción no encontrada.');
            redirect('/admin/promotions');
        }

        $products = Database::all('SELECT id, name, price FROM products ORDER BY name ASC');
        $selected = array_column(
            Database::all('SELECT product_id FROM promotion_products WHERE promotion_id = :id', ['id' => (int) $id]),
            'product_id'
        );

        view('admin/promotions/form', [
            'pageTitle' => 'Editar promoción',
            'promotion' => $promotion,
            'selectedProducts' => array_map('intval', $selected),
            'products' => $products,
            'action' => '/admin/promotions/' . (int) $id,
        ], 'admin');
    }

    public function update(string $id): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        $promotion = Database::first('SELECT * FROM promotions WHERE id = :id', ['id' => (int) $id]);
        if ($promotion === null) {
            flash('error', 'Promoción no encontrada.');
            redirect('/admin/promotions');
        }

        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title === '') {
            flash('error', 'El título de la promoción es obligatorio.');
            redirect('/admin/promotions/' . (int) $id . '/edit');
        }

        $type = in_array($_POST['promo_type'] ?? '', ['combo', 'percentage', 'fixed'], true) ? (string) $_POST['promo_type'] : 'combo';
        $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
        $code = $code !== '' ? $code : null;

        try {
            $newImage = Upload::store('image', 'promotions', 'image');
            $image = $newImage ?? $promotion['image'];
            if (!empty($_POST['remove_image']) && $newImage === null) {
                $image = null;
            }
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/promotions/' . (int) $id . '/edit');
        }

        if ($image !== $promotion['image'] && $promotion['image']) {
            Upload::delete((string) $promotion['image']);
        }

        Database::execute(
            'UPDATE promotions SET title = :title, slug = :slug, description = :desc, promo_type = :type,
             discount_value = :disc, combo_price = :combo, code = :code, image = :image, starts_at = :starts,
             ends_at = :ends, active = :active, featured = :featured, sort = :sort
             WHERE id = :id',
            [
                'title' => $title,
                'slug' => $this->uniqueSlug(slugify($title), (int) $id),
                'desc' => trim((string) ($_POST['description'] ?? '')),
                'type' => $type,
                'disc' => max(0.0, (float) str_replace(',', '.', (string) ($_POST['discount_value'] ?? 0))),
                'combo' => trim((string) ($_POST['combo_price'] ?? '')) !== '' ? max(0.0, (float) str_replace(',', '.', (string) $_POST['combo_price'])) : null,
                'code' => $code,
                'image' => $image,
                'starts' => trim((string) ($_POST['starts_at'] ?? '')) ?: null,
                'ends' => trim((string) ($_POST['ends_at'] ?? '')) ?: null,
                'active' => isset($_POST['active']) ? 1 : 0,
                'featured' => isset($_POST['featured']) ? 1 : 0,
                'sort' => (int) ($_POST['sort'] ?? 0),
                'id' => (int) $id,
            ]
        );

        $this->syncProducts((int) $id, $_POST['product_ids'] ?? []);
        flash('success', 'Promoción actualizada correctamente.');
        redirect('/admin/promotions');
    }

    public function toggle(string $id): void
    {
        Auth::require();
        csrf_verify();
        $row = Database::first('SELECT active FROM promotions WHERE id = :id', ['id' => (int) $id]);
        if ($row) {
            $next = (int) $row['active'] === 1 ? 0 : 1;
            Database::execute('UPDATE promotions SET active = :v WHERE id = :id', ['v' => $next, 'id' => (int) $id]);
            flash('success', $next ? 'Promoción activada.' : 'Promoción desactivada.');
        }
        redirect('/admin/promotions');
    }

    public function destroy(string $id): void
    {
        Auth::require();
        csrf_verify();
        $row = Database::first('SELECT image FROM promotions WHERE id = :id', ['id' => (int) $id]);
        if ($row) {
            Upload::delete($row['image']);
            Database::execute('DELETE FROM promotions WHERE id = :id', ['id' => (int) $id]);
            flash('success', 'Promoción eliminada.');
        }
        redirect('/admin/promotions');
    }

    private function syncProducts(int $promoId, mixed $ids): void
    {
        Database::execute('DELETE FROM promotion_products WHERE promotion_id = :id', ['id' => $promoId]);
        if (!is_array($ids)) {
            return;
        }
        $seen = [];
        foreach ($ids as $raw) {
            $pid = (int) $raw;
            if ($pid <= 0 || isset($seen[$pid])) {
                continue;
            }
            $seen[$pid] = true;
            Database::execute(
                'INSERT OR IGNORE INTO promotion_products (promotion_id, product_id, quantity) VALUES (:promo, :prod, 1)',
                ['promo' => $promoId, 'prod' => $pid]
            );
        }
    }

    private function uniqueSlug(string $base, ?int $excludeId = null): string
    {
        $slug = $base;
        $i = 2;
        while (true) {
            $row = $excludeId
                ? Database::first('SELECT id FROM promotions WHERE slug = :slug AND id != :id', ['slug' => $slug, 'id' => $excludeId])
                : Database::first('SELECT id FROM promotions WHERE slug = :slug', ['slug' => $slug]);
            if ($row === null) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }
}
