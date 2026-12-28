<?php

declare(strict_types=1);

use App\Router;
use App\Controllers\HomeController;
use App\Controllers\MenuController;
use App\Controllers\PromotionController;
use App\Controllers\PageController;
use App\Controllers\ReservationController;
use App\Controllers\CheckoutController;
use App\Controllers\ApiController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\BannerController;
use App\Controllers\Admin\CategoryController;
use App\Controllers\Admin\ProductController;
use App\Controllers\Admin\OrderController;
use App\Controllers\Admin\CustomerController;
use App\Controllers\Admin\ReservationController as AdminReservationController;
use App\Controllers\Admin\PromotionController as AdminPromotionController;
use App\Controllers\Admin\HoursController;
use App\Controllers\Admin\SettingsController;

require dirname(__DIR__) . '/src/bootstrap.php';

$router = new Router();

/* ----------------------------- Sitio público ----------------------------- */
$router->get('/', [HomeController::class, 'index']);
$router->get('/menu', [MenuController::class, 'index']);
$router->get('/menu/{id}', [MenuController::class, 'show']);
$router->get('/promociones', [PromotionController::class, 'index']);
$router->get('/nosotros', [PageController::class, 'about']);
$router->get('/contacto', [PageController::class, 'contact']);
$router->get('/reservas', [ReservationController::class, 'index']);
$router->post('/reservas', [ReservationController::class, 'store']);

// Carrito, checkout y seguimiento de pedido
$router->get('/checkout', [CheckoutController::class, 'index']);
$router->post('/checkout', [CheckoutController::class, 'store']);
$router->get('/pedido/{code}', [CheckoutController::class, 'track']);

// Endpoints JSON ligeros para carrito y códigos promocionales
$router->post('/api/cart/validate', [ApiController::class, 'validateCart']);
$router->post('/api/promotions/check', [ApiController::class, 'checkPromo']);

// Redirecciones de compatibilidad para rutas antiguas
$router->get('/tienda', static fn () => redirect('/menu'));
$router->get('/tienda/{id}', static fn (string $id) => redirect('/menu/' . (int) $id));
$router->get('/cursos', static fn () => redirect('/promociones'));

/* --------------------------- Panel administrativo ------------------------ */
$router->get('/admin/login', [AuthController::class, 'showLogin']);
$router->post('/admin/login', [AuthController::class, 'login']);
$router->post('/admin/logout', [AuthController::class, 'logout']);

$router->get('/admin', [DashboardController::class, 'index']);

// Banners
$router->get('/admin/banners', [BannerController::class, 'index']);
$router->get('/admin/banners/create', [BannerController::class, 'create']);
$router->post('/admin/banners', [BannerController::class, 'store']);
$router->get('/admin/banners/{id}/edit', [BannerController::class, 'edit']);
$router->post('/admin/banners/{id}', [BannerController::class, 'update']);
$router->post('/admin/banners/{id}/toggle', [BannerController::class, 'toggle']);
$router->post('/admin/banners/{id}/delete', [BannerController::class, 'destroy']);

// Categorías
$router->get('/admin/categories', [CategoryController::class, 'index']);
$router->get('/admin/categories/create', [CategoryController::class, 'create']);
$router->post('/admin/categories', [CategoryController::class, 'store']);
$router->get('/admin/categories/{id}/edit', [CategoryController::class, 'edit']);
$router->post('/admin/categories/{id}', [CategoryController::class, 'update']);
$router->post('/admin/categories/{id}/toggle', [CategoryController::class, 'toggle']);
$router->post('/admin/categories/{id}/sort', [CategoryController::class, 'updateSort']);
$router->post('/admin/categories/{id}/delete', [CategoryController::class, 'destroy']);

// Productos y menú
$router->get('/admin/products', [ProductController::class, 'index']);
$router->get('/admin/products/create', [ProductController::class, 'create']);
$router->post('/admin/products', [ProductController::class, 'store']);
$router->get('/admin/products/{id}/edit', [ProductController::class, 'edit']);
$router->post('/admin/products/{id}', [ProductController::class, 'update']);
$router->post('/admin/products/{id}/toggle-active', [ProductController::class, 'toggleActive']);
$router->post('/admin/products/{id}/toggle-stock', [ProductController::class, 'toggleStock']);
$router->post('/admin/products/{id}/toggle-featured', [ProductController::class, 'toggleFeatured']);
$router->post('/admin/products/{id}/sort', [ProductController::class, 'updateSort']);
$router->post('/admin/products/{id}/delete', [ProductController::class, 'destroy']);
$router->post('/admin/products/{id}/images/{imageId}/primary', [ProductController::class, 'setPrimaryImage']);
$router->post('/admin/products/{id}/images/{imageId}/delete', [ProductController::class, 'destroyImage']);

// Pedidos
$router->get('/admin/orders', [OrderController::class, 'index']);
$router->get('/admin/orders/{id}', [OrderController::class, 'show']);
$router->post('/admin/orders/{id}/status', [OrderController::class, 'updateStatus']);
$router->post('/admin/orders/{id}/payment', [OrderController::class, 'updatePayment']);

// Clientes
$router->get('/admin/customers', [CustomerController::class, 'index']);
$router->get('/admin/customers/{id}', [CustomerController::class, 'show']);
$router->post('/admin/customers/{id}', [CustomerController::class, 'update']);

// Reservas
$router->get('/admin/reservations', [AdminReservationController::class, 'index']);
$router->post('/admin/reservations', [AdminReservationController::class, 'store']);
$router->post('/admin/reservations/{id}/status', [AdminReservationController::class, 'updateStatus']);
$router->post('/admin/reservations/{id}/delete', [AdminReservationController::class, 'destroy']);

// Promociones
$router->get('/admin/promotions', [AdminPromotionController::class, 'index']);
$router->get('/admin/promotions/create', [AdminPromotionController::class, 'create']);
$router->post('/admin/promotions', [AdminPromotionController::class, 'store']);
$router->get('/admin/promotions/{id}/edit', [AdminPromotionController::class, 'edit']);
$router->post('/admin/promotions/{id}', [AdminPromotionController::class, 'update']);
$router->post('/admin/promotions/{id}/toggle', [AdminPromotionController::class, 'toggle']);
$router->post('/admin/promotions/{id}/delete', [AdminPromotionController::class, 'destroy']);

// Horarios
$router->get('/admin/hours', [HoursController::class, 'index']);
$router->post('/admin/hours', [HoursController::class, 'update']);

// Ajustes y configuración del sitio
$router->get('/admin/settings', [SettingsController::class, 'index']);
$router->post('/admin/settings', [SettingsController::class, 'update']);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
