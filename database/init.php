<?php

declare(strict_types=1);

/**
 * Inicializa la base de datos SQLite para Cafetería Aroma.
 * Crea el esquema y siembra únicamente contenido de catálogo y configuración
 * (NO genera pedidos, ventas, clientes ni reservas falsas).
 *
 * Uso:
 *   php database/init.php           (inicializa si está vacía, conserva datos si ya existen)
 *   php database/init.php --fresh   (solo desarrollo: elimina y recrea DB_PATH)
 */

require dirname(__DIR__) . '/src/bootstrap.php';

use App\Database;

$fresh = in_array('--fresh', $argv ?? [], true);
$dbPath = (string) config('database.path');

if ($fresh && is_file($dbPath)) {
    // Protección: nunca borrar la base original db_personal.sqlite ni db.sqlite por accidente.
    $base = basename($dbPath);
    if (in_array($base, ['db_personal.sqlite', 'db.sqlite'], true)) {
        fwrite(STDERR, "Protección activa: no se permite --fresh sobre la base original ($base). Configura DB_PATH hacia una base independiente.\n");
        exit(1);
    }
    @unlink($dbPath);
    if (is_file($dbPath . '-wal')) @unlink($dbPath . '-wal');
    if (is_file($dbPath . '-shm')) @unlink($dbPath . '-shm');
    echo "Base de datos eliminada (--fresh): $dbPath\n";
}

$pdo = Database::connection();

$schema = file_get_contents(__DIR__ . '/schema.sql');
if ($schema === false) {
    fwrite(STDERR, "No se pudo leer schema.sql\n");
    exit(1);
}
$pdo->exec($schema);
echo "Esquema aplicado en: $dbPath\n";

$hasData = (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn() > 0
    || (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() > 0;

if ($hasData && !$fresh) {
    echo "La base de datos ya contiene catálogo. Nada que sobrescribir.\n";
    exit(0);
}

$pdo->beginTransaction();

try {
    /* ---------------------------- Horarios base ----------------------------- */
    $hours = [
        [1, 'Lunes',     '07:30', '21:00', 0],
        [2, 'Martes',    '07:30', '21:00', 0],
        [3, 'Miércoles', '07:30', '21:00', 0],
        [4, 'Jueves',    '07:30', '21:00', 0],
        [5, 'Viernes',   '07:30', '22:00', 0],
        [6, 'Sábado',    '08:00', '22:00', 0],
        [7, 'Domingo',   '08:30', '20:00', 0],
    ];
    $stmtHour = $pdo->prepare(
        'INSERT OR REPLACE INTO business_hours (day_of_week, day_name, open_time, close_time, is_closed, sort)
         VALUES (:dow, :name, :open, :close, :closed, :sort)'
    );
    foreach ($hours as [$dow, $name, $open, $close, $closed]) {
        $stmtHour->execute([
            'dow' => $dow, 'name' => $name, 'open' => $open,
            'close' => $close, 'closed' => $closed, 'sort' => $dow,
        ]);
    }
    echo "Horarios sembrados: " . count($hours) . "\n";

    /* ------------------------------ Banners --------------------------------- */
    $banners = [
        [
            'kind' => 'hero',
            'title' => 'El aroma que convierte cada mañana en un ritual',
            'subtitle' => 'Café de especialidad recién tostado',
            'description' => 'Disfruta espresso artesanal, pastelería horneada cada día y un espacio cálido pensado para conversar, trabajar o pausar el ritmo.',
            'bg_image' => is_file(BASE_PATH . '/public/assets/uploads/seed/hero-cafeteria.jpg') ? 'seed/hero-cafeteria.jpg' : null,
            'video' => null,
            'button1_title' => 'Ver nuestro menú',
            'button1_url' => '/menu',
            'button2_title' => 'Reservar mesa',
            'button2_url' => '/reservas',
            'active' => 1,
            'sort' => 1,
        ],
        [
            'kind' => 'about',
            'title' => 'Cada taza cuenta una historia de origen',
            'subtitle' => 'Nuestra filosofía',
            'description' => 'Trabajamos con pequeños productores y tostado artesanal en lotes pequeños para resaltar las notas naturales de cacao, caramelo y frutos secos.',
            'bg_image' => is_file(BASE_PATH . '/public/assets/uploads/seed/barista-about.jpg') ? 'seed/barista-about.jpg' : (is_file(BASE_PATH . '/public/assets/uploads/seed/hero-cafeteria.jpg') ? 'seed/hero-cafeteria.jpg' : null),
            'video' => null,
            'button1_title' => 'Conoce nuestra historia',
            'button1_url' => '/nosotros',
            'button2_title' => 'Visítanos',
            'button2_url' => '/contacto',
            'active' => 1,
            'sort' => 2,
        ],
    ];
    $stmtBanner = $pdo->prepare(
        'INSERT INTO banners (kind, title, subtitle, description, bg_image, video, button1_title, button1_url, button2_title, button2_url, active, sort)
         VALUES (:kind, :title, :subtitle, :description, :bg_image, :video, :button1_title, :button1_url, :button2_title, :button2_url, :active, :sort)'
    );
    foreach ($banners as $b) {
        $stmtBanner->execute($b);
    }
    echo "Banners sembrados: " . count($banners) . "\n";

    /* ----------------------------- Categorías ------------------------------- */
    $pickImg = static function (string ...$candidates): ?string {
        foreach ($candidates as $c) {
            if (is_file(BASE_PATH . '/public/assets/uploads/seed/' . $c)) {
                return 'seed/' . $c;
            }
        }
        return null;
    };

    $categories = [
        ['name' => 'Cafés calientes', 'slug' => 'cafes-calientes', 'description' => 'Espresso de especialidad, lattes cremosos e infusiones filtradas.', 'image' => $pickImg('cappuccino-caliente.jpg', 'hero-cafeteria.jpg'), 'sort' => 1],
        ['name' => 'Cafés fríos',     'slug' => 'cafes-frios',     'description' => 'Cold brew, iced lattes y bebidas heladas para días soleados.',     'image' => $pickImg('iced-latte.jpg'), 'sort' => 2],
        ['name' => 'Desayunos',       'slug' => 'desayunos',       'description' => 'Tostadas de masa madre, huevos poché y bowls nutritivos.',         'image' => $pickImg('desayuno-croissant.jpg', 'hero-cafeteria.jpg'), 'sort' => 3],
        ['name' => 'Sándwiches',      'slug' => 'sandwiches',      'description' => 'Pan artesanal recién horneado con ingredientes frescos.',          'image' => $pickImg('desayuno-croissant.jpg', 'postres-cheesecake.jpg'), 'sort' => 4],
        ['name' => 'Postres',         'slug' => 'postres',         'description' => 'Tartas, cheesecake vasco y brownies húmedos de cacao.',            'image' => $pickImg('postres-cheesecake.jpg'), 'sort' => 5],
        ['name' => 'Pastelería',      'slug' => 'pasteleria',      'description' => 'Croissants hojaldrados, rolls de canela y galletas tibias.',       'image' => $pickImg('desayuno-croissant.jpg', 'postres-cheesecake.jpg'), 'sort' => 6],
        ['name' => 'Bebidas',         'slug' => 'bebidas',         'description' => 'Chocolate caliente, matcha ceremonial, chai y jugos naturales.',   'image' => $pickImg('iced-latte.jpg', 'cappuccino-caliente.jpg'), 'sort' => 7],
        ['name' => 'Combos',          'slug' => 'combos',          'description' => 'Combinaciones pensadas para tu desayuno o merienda ideal.',        'image' => $pickImg('hero-cafeteria.jpg', 'desayuno-croissant.jpg'), 'sort' => 8],
    ];
    $stmtCat = $pdo->prepare(
        'INSERT INTO categories (name, slug, description, image, sort, active)
         VALUES (:name, :slug, :description, :image, :sort, 1)'
    );
    $catIds = [];
    foreach ($categories as $c) {
        $stmtCat->execute($c);
        $catIds[$c['slug']] = (int) $pdo->lastInsertId();
    }
    echo "Categorías sembradas: " . count($categories) . "\n";

    /* ------------------------------ Productos ------------------------------- */
    $products = [
        // Cafés calientes
        ['cat' => 'cafes-calientes', 'name' => 'Cappuccino de la Casa', 'slug' => 'cappuccino-de-la-casa', 'price' => 12.00, 'featured' => 1, 'stock' => null, 'prep' => 5, 'desc' => 'Doble shot de espresso con leche vaporizada sedosa y microespuma aterciopelada.', 'img' => $pickImg('cappuccino-caliente.jpg', 'hero-cafeteria.jpg')],
        ['cat' => 'cafes-calientes', 'name' => 'Flat White',            'slug' => 'flat-white',            'price' => 11.50, 'featured' => 1, 'stock' => null, 'prep' => 5, 'desc' => 'Intenso doble ristretto equilibrado con leche cremosa a temperatura perfecta.', 'img' => $pickImg('cappuccino-caliente.jpg', 'hero-cafeteria.jpg')],
        ['cat' => 'cafes-calientes', 'name' => 'Latte Vainilla Artesanal', 'slug' => 'latte-vainilla-artesanal', 'price' => 13.50, 'featured' => 0, 'stock' => null, 'prep' => 6, 'desc' => 'Espresso suave con sirope casero de vainilla natural y arte latte.', 'img' => $pickImg('barista-about.jpg', 'cappuccino-caliente.jpg', 'hero-cafeteria.jpg')],
        ['cat' => 'cafes-calientes', 'name' => 'Espresso Doble',        'slug' => 'espresso-doble',        'price' => 8.50,  'featured' => 0, 'stock' => null, 'prep' => 3, 'desc' => 'Extracción intensa de nuestro blend de altura con notas a chocolate amargo y nuez.', 'img' => $pickImg('hero-cafeteria.jpg')],
        // Cafés fríos
        ['cat' => 'cafes-frios', 'name' => 'Iced Caramel Latte', 'slug' => 'iced-caramel-latte', 'price' => 14.50, 'featured' => 1, 'stock' => null, 'prep' => 4, 'desc' => 'Espresso recién extraído sobre hielo, leche fría y caramelo salado artesanal.', 'img' => $pickImg('iced-latte.jpg')],
        ['cat' => 'cafes-frios', 'name' => 'Cold Brew 18h',      'slug' => 'cold-brew-18h',      'price' => 13.00, 'featured' => 1, 'stock' => 20,   'prep' => 2, 'desc' => 'Infusión en frío durante 18 horas: refrescante, achocolatado y baja acidez.', 'img' => $pickImg('iced-latte.jpg')],
        ['cat' => 'cafes-frios', 'name' => 'Iced Mocha',         'slug' => 'iced-mocha',         'price' => 15.00, 'featured' => 0, 'stock' => null, 'prep' => 5, 'desc' => 'Cacao puro al 70%, espresso doble, hielo y leche fría cremosa.', 'img' => $pickImg('iced-latte.jpg')],
        // Desayunos
        ['cat' => 'desayunos', 'name' => 'Tostada de Palta y Huevo Poché', 'slug' => 'tostada-palta-huevo-poche', 'price' => 21.00, 'featured' => 1, 'stock' => 15, 'prep' => 12, 'desc' => 'Pan de masa madre tostado con palta fresca, huevo poché, semillas y aceite de oliva.', 'img' => $pickImg('desayuno-croissant.jpg', 'hero-cafeteria.jpg')],
        ['cat' => 'desayunos', 'name' => 'Bowl de Yogur y Granola', 'slug' => 'bowl-yogur-granola', 'price' => 18.00, 'featured' => 0, 'stock' => 12, 'prep' => 6, 'desc' => 'Yogur griego natural, granola horneada con miel, frutos rojos y semillas de chía.', 'img' => $pickImg('desayuno-croissant.jpg', 'postres-cheesecake.jpg')],
        // Sándwiches
        ['cat' => 'sandwiches', 'name' => 'Croissant Jamón y Queso Gruyère', 'slug' => 'croissant-jamon-gruyere', 'price' => 17.50, 'featured' => 0, 'stock' => 14, 'prep' => 8, 'desc' => 'Croissant de mantequilla horneado al día, jamón artesanal y queso fundido.', 'img' => $pickImg('desayuno-croissant.jpg', 'hero-cafeteria.jpg')],
        ['cat' => 'sandwiches', 'name' => 'Ciabatta Caprese Pesto', 'slug' => 'ciabatta-caprese-pesto', 'price' => 19.50, 'featured' => 0, 'stock' => 10, 'prep' => 10, 'desc' => 'Pan ciabatta crujiente, mozzarella fresca, tomate confitado y pesto de albahaca.', 'img' => $pickImg('desayuno-croissant.jpg', 'hero-cafeteria.jpg')],
        // Postres
        ['cat' => 'postres', 'name' => 'Cheesecake Vasco', 'slug' => 'cheesecake-vasco', 'price' => 16.50, 'featured' => 1, 'stock' => 10, 'prep' => 3, 'desc' => 'Cremoso por dentro, caramelizado por fuera, servido con ligero toque de cacao.', 'img' => $pickImg('postres-cheesecake.jpg')],
        ['cat' => 'postres', 'name' => 'Brownie de Chocolate Belga', 'slug' => 'brownie-chocolate-belga', 'price' => 12.00, 'featured' => 1, 'stock' => 4, 'prep' => 3, 'desc' => 'Húmedo, intenso y tibio, elaborado con chocolate oscuro al 70% y nueces.', 'img' => $pickImg('postres-cheesecake.jpg')],
        // Pastelería
        ['cat' => 'pasteleria', 'name' => 'Croissant Clásico de Mantequilla', 'slug' => 'croissant-clasico-mantequilla', 'price' => 9.50, 'featured' => 1, 'stock' => 18, 'prep' => 2, 'desc' => 'Hojaldre dorado de 27 capas con mantequilla de primera calidad.', 'img' => $pickImg('desayuno-croissant.jpg', 'postres-cheesecake.jpg')],
        ['cat' => 'pasteleria', 'name' => 'Roll de Canela Glaseado', 'slug' => 'roll-de-canela-glaseado', 'price' => 11.00, 'featured' => 0, 'stock' => 3, 'prep' => 3, 'desc' => 'Masa suave y esponjosa con canela de Ceilán y glaseado de queso crema.', 'img' => $pickImg('postres-cheesecake.jpg')],
        // Bebidas
        ['cat' => 'bebidas', 'name' => 'Matcha Latte Ceremonial', 'slug' => 'matcha-latte-ceremonial', 'price' => 15.50, 'featured' => 0, 'stock' => null, 'prep' => 5, 'desc' => 'Té verde matcha batido a mano con leche vaporizada o vegetal.', 'img' => $pickImg('cappuccino-caliente.jpg', 'iced-latte.jpg')],
        ['cat' => 'bebidas', 'name' => 'Chocolate Caliente Artesanal', 'slug' => 'chocolate-caliente-artesanal', 'price' => 13.00, 'featured' => 0, 'stock' => null, 'prep' => 5, 'desc' => 'Cacao de origen fundido lentamente con leche entera y toque de canela.', 'img' => $pickImg('cappuccino-caliente.jpg', 'hero-cafeteria.jpg')],
        // Combos
        ['cat' => 'combos', 'name' => 'Combo Mañana Aroma', 'slug' => 'combo-manana-aroma', 'price' => 19.90, 'featured' => 1, 'stock' => 15, 'prep' => 7, 'desc' => '1 Cappuccino de la Casa + 1 Croissant clásico recién horneado.', 'img' => $pickImg('hero-cafeteria.jpg', 'desayuno-croissant.jpg')],
    ];

    $stmtProd = $pdo->prepare(
        'INSERT INTO products (category_id, name, slug, description, price, featured, in_stock, stock_qty, low_stock_threshold, prep_time_minutes, active, sort)
         VALUES (:cat_id, :name, :slug, :desc, :price, :featured, 1, :stock, 5, :prep, 1, :sort)'
    );
    $stmtImg = $pdo->prepare(
        'INSERT INTO product_images (product_id, path, is_primary, sort) VALUES (:pid, :path, 1, 0)'
    );
    $prodIds = [];
    foreach ($products as $i => $p) {
        $stmtProd->execute([
            'cat_id' => $catIds[$p['cat']] ?? null,
            'name' => $p['name'],
            'slug' => $p['slug'],
            'desc' => $p['desc'],
            'price' => $p['price'],
            'featured' => $p['featured'],
            'stock' => $p['stock'],
            'prep' => $p['prep'],
            'sort' => $i + 1,
        ]);
        $pid = (int) $pdo->lastInsertId();
        $prodIds[$p['slug']] = $pid;
        if ($p['img']) {
            $stmtImg->execute(['pid' => $pid, 'path' => $p['img']]);
        }
    }
    echo "Productos sembrados: " . count($products) . "\n";

    /* ---------------------------- Promociones ------------------------------- */
    $promos = [
        [
            'title' => 'Dúo de Tarde: Café + Cheesecake',
            'slug' => 'duo-de-tarde-cafe-cheesecake',
            'description' => 'Disfruta un Cappuccino de la Casa acompañado de nuestra porción de Cheesecake Vasco a precio especial.',
            'promo_type' => 'combo',
            'discount_value' => 4.50,
            'combo_price' => 24.00,
            'code' => 'TARDE24',
            'image' => $pickImg('postres-cheesecake.jpg', 'hero-cafeteria.jpg'),
            'featured' => 1,
            'sort' => 1,
            'items' => [['slug' => 'cappuccino-de-la-casa', 'qty' => 1], ['slug' => 'cheesecake-vasco', 'qty' => 1]],
        ],
        [
            'title' => '10% en tu primer pedido web',
            'slug' => '10-primer-pedido-web',
            'description' => 'Usa el código BIENVENIDO en el checkout y recibe 10% de descuento en todo tu pedido para recoger o delivery.',
            'promo_type' => 'percentage',
            'discount_value' => 10.0,
            'combo_price' => null,
            'code' => 'BIENVENIDO',
            'image' => $pickImg('iced-latte.jpg', 'hero-cafeteria.jpg'),
            'featured' => 1,
            'sort' => 2,
            'items' => [],
        ],
    ];
    $stmtPromo = $pdo->prepare(
        'INSERT INTO promotions (title, slug, description, promo_type, discount_value, combo_price, code, image, active, featured, sort)
         VALUES (:title, :slug, :description, :promo_type, :discount_value, :combo_price, :code, :image, 1, :featured, :sort)'
    );
    $stmtPP = $pdo->prepare('INSERT INTO promotion_products (promotion_id, product_id, quantity) VALUES (:promo, :prod, :qty)');
    foreach ($promos as $pr) {
        $stmtPromo->execute([
            'title' => $pr['title'],
            'slug' => $pr['slug'],
            'description' => $pr['description'],
            'promo_type' => $pr['promo_type'],
            'discount_value' => $pr['discount_value'],
            'combo_price' => $pr['combo_price'],
            'code' => $pr['code'],
            'image' => $pr['image'],
            'featured' => $pr['featured'],
            'sort' => $pr['sort'],
        ]);
        $promoId = (int) $pdo->lastInsertId();
        foreach ($pr['items'] as $it) {
            if (isset($prodIds[$it['slug']])) {
                $stmtPP->execute(['promo' => $promoId, 'prod' => $prodIds[$it['slug']], 'qty' => $it['qty']]);
            }
        }
    }
    echo "Promociones sembradas: " . count($promos) . "\n";

    /* ------------------------------ Ajustes --------------------------------- */
    $settings = [
        'brand_name' => 'Cafetería Aroma',
        'brand_logo' => '',
        'site_tagline' => 'Café de especialidad y pastelería artesanal',
        'site_description' => 'Una cafetería acogedora donde el café de origen, la pastelería recién horneada y la buena compañía se encuentran cada día.',
        'contact_address' => '',
        'contact_phone' => '+591 64866872',
        'whatsapp_number' => '59164866872',
        'contact_email' => 'joelviraca@gmail.com',
        'instagram_url' => '',
        'facebook_url' => '',
        'tiktok_url' => '',
        'footer_about' => 'Tostamos en pequeños lotes y horneamos cada mañana para ofrecerte un rincón cálido con sabor auténtico.',
        'footer_note' => 'Hecho con pasión cafetera · Atención en salón, para llevar y delivery.',
        'currency_symbol' => 'Bs',
        'currency_code' => 'BOB',
        'color_primary' => '#4a2c20',
        'color_accent' => '#b07142',
        'color_bg' => '#faf6f1',
        'color_surface' => '#ffffff',
        'color_ink' => '#241812',
        'payment_methods_json' => json_encode([
            ['key' => 'efectivo', 'label' => 'Efectivo', 'instructions' => 'Paga en caja o contraentrega en efectivo.', 'enabled' => true],
            ['key' => 'transferencia', 'label' => 'Transferencia bancaria', 'instructions' => 'Te enviaremos el número de cuenta al confirmar tu pedido.', 'enabled' => true],
            ['key' => 'qr', 'label' => 'Pago con QR (Yape / Plin)', 'instructions' => 'Escanea el QR de la cafetería y muestra tu comprobante.', 'enabled' => true],
            ['key' => 'tarjeta', 'label' => 'Tarjeta (POS en tienda)', 'instructions' => 'Disponible al pagar en local o recoger tu pedido.', 'enabled' => true],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        'qr_image' => '',
        'map_embed_url' => '',
        'about_badge' => 'Nuestra historia',
        'about_title' => 'Tostamos calma, aroma y sabor en cada taza',
        'about_story' => "Nacimos con el sueño de crear un espacio cercano donde cada persona se sienta como en casa. Seleccionamos granos de café de altura, los tostamos en pequeños lotes y los acompañamos con pastelería horneada diariamente.\n\nCreemos en los encuentros sin prisa, en las mañanas luminosas y en el cuidado de cada detalle: desde el molido exacto hasta la calidez con la que recibimos tu mesa.",
        'about_philosophy' => 'Trabajamos con ingredientes nobles, comercio justo y recetas honestas. Sin atajos, respetando el tiempo que merece una gran taza de café.',
        'about_atmosphere' => 'Madera natural, luz suave, aroma a café recién molido y rincones tranquilos para trabajar, leer o compartir con quienes más quieres.',
        'about_image' => $pickImg('barista-about.jpg', 'hero-cafeteria.jpg') ?? '',
        'reservation_notice' => 'Las reservas quedan sujetas a confirmación por teléfono o WhatsApp.',
        'whatsapp_greeting' => '¡Hola Cafetería Aroma! Quisiera hacer una consulta.',
    ];
    $stmtSetting = $pdo->prepare('INSERT OR IGNORE INTO settings (key, value) VALUES (:key, :value)');
    foreach ($settings as $key => $value) {
        $stmtSetting->execute(['key' => $key, 'value' => $value]);
    }
    echo "Ajustes sembrados: " . count($settings) . "\n";

    $pdo->commit();
    echo "\nListo. Base de datos inicializada sin datos operativos falsos.\n";
    echo "Ruta: $dbPath\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    fwrite(STDERR, "Error al sembrar la base de datos: " . $e->getMessage() . "\n");
    exit(1);
}
