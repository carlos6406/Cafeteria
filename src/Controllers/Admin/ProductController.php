<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;
use App\Upload;

final class ProductController
{
    public function index(): void
    {
        Auth::require();
        Database::ensureSchema();

        $search = trim((string) ($_GET['q'] ?? ''));
        $categoryId = (int) ($_GET['category_id'] ?? 0);
        $sort = trim((string) ($_GET['sort'] ?? 'orden'));

        $where = ['1=1'];
        $params = [];

        if ($search !== '') {
            $where[] = '(p.name LIKE :q OR COALESCE(p.description, "") LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }
        if ($categoryId > 0) {
            $where[] = 'p.category_id = :cat';
            $params['cat'] = $categoryId;
        }

        $orderSql = match ($sort) {
            'nombre'      => 'p.name ASC',
            'precio_asc'  => 'p.price ASC',
            'precio_desc' => 'p.price DESC',
            'recientes'   => 'p.id DESC',
            default       => 'p.sort ASC, p.id DESC',
        };

        $whereSql = implode(' AND ', $where);
        $products = Database::all(
            "SELECT p.*, c.name AS category_name,
                    (SELECT COUNT(*) FROM product_images pi WHERE pi.product_id = p.id) AS images_count,
                    (SELECT path FROM product_images pi WHERE pi.product_id = p.id ORDER BY pi.is_primary DESC, pi.sort ASC, pi.id ASC LIMIT 1) AS image
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE $whereSql
             ORDER BY $orderSql",
            $params
        );

        $categories = Database::all('SELECT id, name FROM categories ORDER BY sort ASC, name ASC');

        view('admin/products/index', [
            'pageTitle' => 'Productos y menú',
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'categoryId' => $categoryId,
            'sort' => $sort,
        ], 'admin');
    }

    public function create(): void
    {
        Auth::require();
        Database::ensureSchema();
        $categories = Database::all('SELECT id, name FROM categories ORDER BY sort ASC, name ASC');

        view('admin/products/form', [
            'pageTitle' => 'Nuevo producto',
            'product' => null,
            'images' => [],
            'categories' => $categories,
            'action' => '/admin/products',
        ], 'admin');
    }

    public function store(): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        $name = trim((string) ($_POST['name'] ?? ''));
        $price = $this->price($_POST['price'] ?? '');
        if ($name === '') {
            flash('error', 'El nombre del producto es obligatorio.');
            redirect('/admin/products/create');
        }
        if ($price === null) {
            flash('error', 'Ingresa un precio válido mayor o igual a 0.');
            redirect('/admin/products/create');
        }

        $categoryId = (int) ($_POST['category_id'] ?? 0) ?: null;
        $stockQty = trim((string) ($_POST['stock_qty'] ?? '')) === '' ? null : max(0, (int) $_POST['stock_qty']);
        $prepTime = trim((string) ($_POST['prep_time_minutes'] ?? '')) === '' ? null : max(1, (int) $_POST['prep_time_minutes']);
        $inStock = isset($_POST['in_stock']) ? 1 : 0;
        if ($stockQty !== null && $stockQty === 0) {
            $inStock = 0;
        }

        Database::execute(
            'INSERT INTO products (category_id, name, slug, description, price, featured, in_stock, stock_qty, low_stock_threshold, prep_time_minutes, active, sort)
             VALUES (:cat_id, :name, :slug, :description, :price, :featured, :in_stock, :stock_qty, :threshold, :prep, :active, :sort)',
            [
                'cat_id' => $categoryId,
                'name' => $name,
                'slug' => $this->uniqueSlug(slugify($name)),
                'description' => trim((string) ($_POST['description'] ?? '')),
                'price' => $price,
                'featured' => isset($_POST['featured']) ? 1 : 0,
                'in_stock' => $inStock,
                'stock_qty' => $stockQty,
                'threshold' => max(1, (int) ($_POST['low_stock_threshold'] ?? 5)),
                'prep' => $prepTime,
                'active' => isset($_POST['active']) ? 1 : 0,
                'sort' => (int) ($_POST['sort'] ?? 0),
            ]
        );
        $productId = Database::lastId();

        try {
            $paths = Upload::storeMany('images', 'products', 'image');
            $this->saveImages($productId, $paths);
        } catch (\RuntimeException $e) {
            flash('error', 'Producto creado, pero hubo un error con la imagen: ' . $e->getMessage());
            redirect('/admin/products/' . $productId . '/edit');
        }

        flash('success', 'Producto creado correctamente.');
        redirect('/admin/products');
    }

    public function edit(string $id): void
    {
        Auth::require();
        Database::ensureSchema();
        $product = Database::first('SELECT * FROM products WHERE id = :id', ['id' => (int) $id]);
        if ($product === null) {
            flash('error', 'Producto no encontrado.');
            redirect('/admin/products');
        }

        $images = Database::all('SELECT * FROM product_images WHERE product_id = :id ORDER BY is_primary DESC, sort ASC, id ASC', ['id' => (int) $id]);
        $categories = Database::all('SELECT id, name FROM categories ORDER BY sort ASC, name ASC');

        view('admin/products/form', [
            'pageTitle' => 'Editar producto',
            'product' => $product,
            'images' => $images,
            'categories' => $categories,
            'action' => '/admin/products/' . (int) $id,
        ], 'admin');
    }

    public function update(string $id): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        $product = Database::first('SELECT * FROM products WHERE id = :id', ['id' => (int) $id]);
        if ($product === null) {
            flash('error', 'Producto no encontrado.');
            redirect('/admin/products');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $price = $this->price($_POST['price'] ?? '');
        if ($name === '' || $price === null) {
            flash('error', 'Nombre y precio válido son obligatorios.');
            redirect('/admin/products/' . (int) $id . '/edit');
        }

        $categoryId = (int) ($_POST['category_id'] ?? 0) ?: null;
        $stockQty = trim((string) ($_POST['stock_qty'] ?? '')) === '' ? null : max(0, (int) $_POST['stock_qty']);
        $prepTime = trim((string) ($_POST['prep_time_minutes'] ?? '')) === '' ? null : max(1, (int) $_POST['prep_time_minutes']);
        $inStock = isset($_POST['in_stock']) ? 1 : 0;
        if ($stockQty !== null && $stockQty === 0) {
            $inStock = 0;
        }

        Database::execute(
            'UPDATE products
             SET category_id = :cat_id, name = :name, slug = :slug, description = :description, price = :price,
                 featured = :featured, in_stock = :in_stock, stock_qty = :stock_qty, low_stock_threshold = :threshold,
                 prep_time_minutes = :prep, active = :active, sort = :sort, updated_at = datetime("now", "localtime")
             WHERE id = :id',
            [
                'cat_id' => $categoryId,
                'name' => $name,
                'slug' => $this->uniqueSlug(slugify($name), (int) $id),
                'description' => trim((string) ($_POST['description'] ?? '')),
                'price' => $price,
                'featured' => isset($_POST['featured']) ? 1 : 0,
                'in_stock' => $inStock,
                'stock_qty' => $stockQty,
                'threshold' => max(1, (int) ($_POST['low_stock_threshold'] ?? 5)),
                'prep' => $prepTime,
                'active' => isset($_POST['active']) ? 1 : 0,
                'sort' => (int) ($_POST['sort'] ?? 0),
                'id' => (int) $id,
            ]
        );

        try {
            $paths = Upload::storeMany('images', 'products', 'image');
            $this->saveImages((int) $id, $paths);
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/products/' . (int) $id . '/edit');
        }

        flash('success', 'Producto actualizado correctamente.');
        redirect('/admin/products/' . (int) $id . '/edit');
    }

    public function toggleActive(string $id): void
    {
        Auth::require();
        csrf_verify();
        $row = Database::first('SELECT active FROM products WHERE id = :id', ['id' => (int) $id]);
        if ($row) {
            $next = (int) $row['active'] === 1 ? 0 : 1;
            Database::execute('UPDATE products SET active = :v, updated_at = datetime("now", "localtime") WHERE id = :id', ['v' => $next, 'id' => (int) $id]);
            flash('success', $next ? 'Producto activado en el menú.' : 'Producto desactivado del menú.');
        }
        redirect('/admin/products');
    }

    public function toggleStock(string $id): void
    {
        Auth::require();
        csrf_verify();
        $row = Database::first('SELECT in_stock FROM products WHERE id = :id', ['id' => (int) $id]);
        if ($row) {
            $next = (int) $row['in_stock'] === 1 ? 0 : 1;
            Database::execute('UPDATE products SET in_stock = :v, updated_at = datetime("now", "localtime") WHERE id = :id', ['v' => $next, 'id' => (int) $id]);
            flash('success', $next ? 'Producto marcado como disponible.' : 'Producto marcado como agotado.');
        }
        redirect('/admin/products');
    }

    public function toggleFeatured(string $id): void
    {
        Auth::require();
        csrf_verify();
        $row = Database::first('SELECT featured FROM products WHERE id = :id', ['id' => (int) $id]);
        if ($row) {
            $next = (int) $row['featured'] === 1 ? 0 : 1;
            Database::execute('UPDATE products SET featured = :v, updated_at = datetime("now", "localtime") WHERE id = :id', ['v' => $next, 'id' => (int) $id]);
            flash('success', $next ? 'Producto marcado como destacado.' : 'Producto quitado de destacados.');
        }
        redirect('/admin/products');
    }

    public function updateSort(string $id): void
    {
        Auth::require();
        csrf_verify();
        $sort = max(0, (int) ($_POST['sort'] ?? 0));
        Database::execute('UPDATE products SET sort = :sort, updated_at = datetime("now", "localtime") WHERE id = :id', ['sort' => $sort, 'id' => (int) $id]);
        flash('success', 'Orden del producto actualizado.');
        redirect('/admin/products');
    }

    public function setPrimaryImage(string $id, string $imageId): void
    {
        Auth::require();
        csrf_verify();
        Database::execute('UPDATE product_images SET is_primary = 0 WHERE product_id = :pid', ['pid' => (int) $id]);
        Database::execute('UPDATE product_images SET is_primary = 1 WHERE id = :img AND product_id = :pid', ['img' => (int) $imageId, 'pid' => (int) $id]);
        flash('success', 'Imagen principal actualizada.');
        redirect('/admin/products/' . (int) $id . '/edit');
    }

    public function destroyImage(string $id, string $imageId): void
    {
        Auth::require();
        csrf_verify();
        $image = Database::first(
            'SELECT * FROM product_images WHERE id = :image AND product_id = :product',
            ['image' => (int) $imageId, 'product' => (int) $id]
        );
        if ($image !== null) {
            Upload::delete((string) $image['path']);
            Database::execute('DELETE FROM product_images WHERE id = :id', ['id' => (int) $imageId]);
            // Asegura una nueva imagen principal si se borró la actual.
            if ((int) $image['is_primary'] === 1) {
                $next = Database::first('SELECT id FROM product_images WHERE product_id = :pid ORDER BY sort ASC, id ASC LIMIT 1', ['pid' => (int) $id]);
                if ($next) {
                    Database::execute('UPDATE product_images SET is_primary = 1 WHERE id = :id', ['id' => (int) $next['id']]);
                }
            }
            flash('success', 'Imagen eliminada.');
        }
        redirect('/admin/products/' . (int) $id . '/edit');
    }

    public function destroy(string $id): void
    {
        Auth::require();
        csrf_verify();

        $images = Database::all('SELECT path FROM product_images WHERE product_id = :id', ['id' => (int) $id]);
        foreach ($images as $img) {
            Upload::delete((string) $img['path']);
        }

        // Los pedidos históricos conservan product_name y unit_price (ON DELETE SET NULL).
        Database::execute('DELETE FROM products WHERE id = :id', ['id' => (int) $id]);
        flash('success', 'Producto eliminado del catálogo.');
        redirect('/admin/products');
    }

    private function saveImages(int $productId, array $paths): void
    {
        if (empty($paths)) {
            return;
        }
        $hasPrimary = (int) Database::first('SELECT COUNT(*) AS c FROM product_images WHERE product_id = :pid AND is_primary = 1', ['pid' => $productId])['c'] > 0;
        $sort = (int) Database::first('SELECT COALESCE(MAX(sort), -1) + 1 AS s FROM product_images WHERE product_id = :pid', ['pid' => $productId])['s'];

        foreach ($paths as $idx => $path) {
            $isPrimary = (!$hasPrimary && $idx === 0) ? 1 : 0;
            Database::execute(
                'INSERT INTO product_images (product_id, path, is_primary, sort) VALUES (:product, :path, :primary, :sort)',
                ['product' => $productId, 'path' => $path, 'primary' => $isPrimary, 'sort' => $sort++]
            );
        }
    }

    private function price(mixed $value): ?float
    {
        $raw = str_replace(',', '.', trim((string) $value));
        if ($raw === '' || !is_numeric($raw)) {
            return null;
        }
        $num = round((float) $raw, 2);
        return $num >= 0 ? $num : null;
    }

    private function uniqueSlug(string $base, ?int $excludeId = null): string
    {
        $slug = $base;
        $i = 2;
        while (true) {
            $row = $excludeId
                ? Database::first('SELECT id FROM products WHERE slug = :slug AND id != :id', ['slug' => $slug, 'id' => $excludeId])
                : Database::first('SELECT id FROM products WHERE slug = :slug', ['slug' => $slug]);
            if ($row === null) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }
}
