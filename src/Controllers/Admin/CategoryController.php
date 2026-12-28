<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;
use App\Upload;

final class CategoryController
{
    public function index(): void
    {
        Auth::require();
        Database::ensureSchema();
        $categories = Database::all(
            'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS products_count
             FROM categories c
             ORDER BY c.sort ASC, c.name ASC'
        );

        view('admin/categories/index', [
            'pageTitle' => 'Categorías',
            'categories' => $categories,
        ], 'admin');
    }

    public function create(): void
    {
        Auth::require();
        view('admin/categories/form', [
            'pageTitle' => 'Nueva categoría',
            'category' => null,
            'action' => '/admin/categories',
        ], 'admin');
    }

    public function store(): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '') {
            flash('error', 'El nombre de la categoría es obligatorio.');
            redirect('/admin/categories/create');
        }

        $slug = $this->uniqueSlug(slugify($name));

        try {
            $image = Upload::store('image', 'categories', 'image');
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/categories/create');
        }

        Database::execute(
            'INSERT INTO categories (name, slug, description, image, sort, active) VALUES (:name, :slug, :description, :image, :sort, :active)',
            [
                'name' => $name,
                'slug' => $slug,
                'description' => trim((string) ($_POST['description'] ?? '')),
                'image' => $image,
                'sort' => (int) ($_POST['sort'] ?? 0),
                'active' => isset($_POST['active']) ? 1 : 0,
            ]
        );

        flash('success', 'Categoría creada correctamente.');
        redirect('/admin/categories');
    }

    public function edit(string $id): void
    {
        Auth::require();
        Database::ensureSchema();
        $category = Database::first('SELECT * FROM categories WHERE id = :id', ['id' => (int) $id]);
        if ($category === null) {
            flash('error', 'Categoría no encontrada.');
            redirect('/admin/categories');
        }

        view('admin/categories/form', [
            'pageTitle' => 'Editar categoría',
            'category' => $category,
            'action' => '/admin/categories/' . (int) $id,
        ], 'admin');
    }

    public function update(string $id): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        $category = Database::first('SELECT * FROM categories WHERE id = :id', ['id' => (int) $id]);
        if ($category === null) {
            flash('error', 'Categoría no encontrada.');
            redirect('/admin/categories');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '') {
            flash('error', 'El nombre de la categoría es obligatorio.');
            redirect('/admin/categories/' . (int) $id . '/edit');
        }

        $slug = $this->uniqueSlug(slugify($name), (int) $id);

        try {
            $newImage = Upload::store('image', 'categories', 'image');
            $image = $newImage ?? $category['image'];
            if (!empty($_POST['remove_image']) && $newImage === null) {
                $image = null;
            }
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/categories/' . (int) $id . '/edit');
        }

        if ($image !== $category['image'] && $category['image']) {
            Upload::delete((string) $category['image']);
        }

        Database::execute(
            'UPDATE categories SET name = :name, slug = :slug, description = :description, image = :image, sort = :sort, active = :active WHERE id = :id',
            [
                'name' => $name,
                'slug' => $slug,
                'description' => trim((string) ($_POST['description'] ?? '')),
                'image' => $image,
                'sort' => (int) ($_POST['sort'] ?? 0),
                'active' => isset($_POST['active']) ? 1 : 0,
                'id' => (int) $id,
            ]
        );

        flash('success', 'Categoría actualizada correctamente.');
        redirect('/admin/categories');
    }

    public function toggle(string $id): void
    {
        Auth::require();
        csrf_verify();
        $cat = Database::first('SELECT active FROM categories WHERE id = :id', ['id' => (int) $id]);
        if ($cat !== null) {
            $next = (int) $cat['active'] === 1 ? 0 : 1;
            Database::execute('UPDATE categories SET active = :active WHERE id = :id', ['active' => $next, 'id' => (int) $id]);
            flash('success', $next ? 'Categoría activada.' : 'Categoría desactivada.');
        }
        redirect('/admin/categories');
    }

    public function updateSort(string $id): void
    {
        Auth::require();
        csrf_verify();
        $sort = max(0, (int) ($_POST['sort'] ?? 0));
        Database::execute('UPDATE categories SET sort = :sort WHERE id = :id', ['sort' => $sort, 'id' => (int) $id]);
        flash('success', 'Orden de categoría actualizado.');
        redirect('/admin/categories');
    }

    public function destroy(string $id): void
    {
        Auth::require();
        csrf_verify();
        $cat = Database::first('SELECT * FROM categories WHERE id = :id', ['id' => (int) $id]);
        if ($cat !== null) {
            Upload::delete($cat['image']);
            Database::execute('DELETE FROM categories WHERE id = :id', ['id' => (int) $id]);
            flash('success', 'Categoría eliminada. Los productos asociados quedaron sin categoría.');
        }
        redirect('/admin/categories');
    }

    private function uniqueSlug(string $base, ?int $excludeId = null): string
    {
        $slug = $base;
        $i = 2;
        while (true) {
            $row = $excludeId
                ? Database::first('SELECT id FROM categories WHERE slug = :slug AND id != :id', ['slug' => $slug, 'id' => $excludeId])
                : Database::first('SELECT id FROM categories WHERE slug = :slug', ['slug' => $slug]);
            if ($row === null) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }
}
