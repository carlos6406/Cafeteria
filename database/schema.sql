-- Esquema de base de datos — Cafetería Aroma (SQLite)
-- Diseñado para mantener integridad referencial e historial completo de pedidos.

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS settings (
    key   TEXT PRIMARY KEY,
    value TEXT
);

CREATE TABLE IF NOT EXISTS banners (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    kind          TEXT    NOT NULL DEFAULT 'hero' CHECK (kind IN ('hero', 'about', 'promo')),
    title         TEXT    DEFAULT '',
    subtitle      TEXT    DEFAULT '',
    description   TEXT    DEFAULT '',
    bg_image      TEXT,
    video         TEXT,
    button1_title TEXT    DEFAULT '',
    button1_url   TEXT    DEFAULT '',
    button2_title TEXT    DEFAULT '',
    button2_url   TEXT    DEFAULT '',
    active        INTEGER NOT NULL DEFAULT 1,
    sort          INTEGER NOT NULL DEFAULT 0,
    created_at    TEXT    NOT NULL DEFAULT (datetime('now', 'localtime'))
);

CREATE TABLE IF NOT EXISTS categories (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    name        TEXT    NOT NULL,
    slug        TEXT    NOT NULL UNIQUE,
    description TEXT    DEFAULT '',
    image       TEXT,
    sort        INTEGER NOT NULL DEFAULT 0,
    active      INTEGER NOT NULL DEFAULT 1,
    created_at  TEXT    NOT NULL DEFAULT (datetime('now', 'localtime'))
);

CREATE TABLE IF NOT EXISTS products (
    id                  INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id         INTEGER,
    name                TEXT    NOT NULL,
    slug                TEXT    NOT NULL UNIQUE,
    description         TEXT    DEFAULT '',
    price               REAL    NOT NULL DEFAULT 0 CHECK (price >= 0),
    featured            INTEGER NOT NULL DEFAULT 0,
    in_stock            INTEGER NOT NULL DEFAULT 1,
    stock_qty           INTEGER DEFAULT NULL,
    low_stock_threshold INTEGER NOT NULL DEFAULT 5,
    prep_time_minutes   INTEGER DEFAULT NULL,
    active              INTEGER NOT NULL DEFAULT 1,
    sort                INTEGER NOT NULL DEFAULT 0,
    created_at          TEXT    NOT NULL DEFAULT (datetime('now', 'localtime')),
    updated_at          TEXT    NOT NULL DEFAULT (datetime('now', 'localtime')),
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS product_images (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER NOT NULL,
    path       TEXT    NOT NULL,
    is_primary INTEGER NOT NULL DEFAULT 0,
    sort       INTEGER NOT NULL DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS customers (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    name            TEXT    NOT NULL,
    phone           TEXT    NOT NULL UNIQUE,
    email           TEXT    DEFAULT '',
    default_address TEXT    DEFAULT '',
    notes           TEXT    DEFAULT '',
    created_at      TEXT    NOT NULL DEFAULT (datetime('now', 'localtime')),
    updated_at      TEXT    NOT NULL DEFAULT (datetime('now', 'localtime'))
);

CREATE TABLE IF NOT EXISTS promotions (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    title          TEXT    NOT NULL,
    slug           TEXT    NOT NULL UNIQUE,
    description    TEXT    DEFAULT '',
    promo_type     TEXT    NOT NULL DEFAULT 'combo' CHECK (promo_type IN ('combo', 'percentage', 'fixed')),
    discount_value REAL    NOT NULL DEFAULT 0 CHECK (discount_value >= 0),
    combo_price    REAL    DEFAULT NULL CHECK (combo_price IS NULL OR combo_price >= 0),
    code           TEXT    DEFAULT NULL UNIQUE,
    image          TEXT,
    starts_at      TEXT    DEFAULT NULL,
    ends_at        TEXT    DEFAULT NULL,
    active         INTEGER NOT NULL DEFAULT 1,
    featured       INTEGER NOT NULL DEFAULT 0,
    sort           INTEGER NOT NULL DEFAULT 0,
    created_at     TEXT    NOT NULL DEFAULT (datetime('now', 'localtime'))
);

CREATE TABLE IF NOT EXISTS promotion_products (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    promotion_id INTEGER NOT NULL,
    product_id   INTEGER NOT NULL,
    quantity     INTEGER NOT NULL DEFAULT 1 CHECK (quantity >= 1),
    UNIQUE (promotion_id, product_id),
    FOREIGN KEY (promotion_id) REFERENCES promotions(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    code             TEXT    NOT NULL UNIQUE,
    customer_id      INTEGER,
    customer_name    TEXT    NOT NULL,
    customer_phone   TEXT    NOT NULL,
    customer_email   TEXT    DEFAULT '',
    delivery_method  TEXT    NOT NULL DEFAULT 'pickup' CHECK (delivery_method IN ('dine_in', 'pickup', 'delivery')),
    delivery_address TEXT    DEFAULT '',
    payment_method   TEXT    NOT NULL DEFAULT 'efectivo',
    payment_status   TEXT    NOT NULL DEFAULT 'pending' CHECK (payment_status IN ('pending', 'paid', 'refunded')),
    status           TEXT    NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'confirmed', 'preparing', 'ready', 'on_the_way', 'delivered', 'cancelled')),
    subtotal         REAL    NOT NULL DEFAULT 0 CHECK (subtotal >= 0),
    discount         REAL    NOT NULL DEFAULT 0 CHECK (discount >= 0),
    total            REAL    NOT NULL DEFAULT 0 CHECK (total >= 0),
    promotion_id     INTEGER,
    promotion_code   TEXT    DEFAULT '',
    notes            TEXT    DEFAULT '',
    created_at       TEXT    NOT NULL DEFAULT (datetime('now', 'localtime')),
    updated_at       TEXT    NOT NULL DEFAULT (datetime('now', 'localtime')),
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL,
    FOREIGN KEY (promotion_id) REFERENCES promotions(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS order_items (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id     INTEGER NOT NULL,
    product_id   INTEGER,
    product_name TEXT    NOT NULL,
    unit_price   REAL    NOT NULL DEFAULT 0 CHECK (unit_price >= 0),
    quantity     INTEGER NOT NULL DEFAULT 1 CHECK (quantity >= 1),
    line_total   REAL    NOT NULL DEFAULT 0 CHECK (line_total >= 0),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS order_status_history (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id   INTEGER NOT NULL,
    status     TEXT    NOT NULL,
    note       TEXT    DEFAULT '',
    created_at TEXT    NOT NULL DEFAULT (datetime('now', 'localtime')),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS reservations (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_name    TEXT    NOT NULL,
    phone            TEXT    NOT NULL,
    email            TEXT    DEFAULT '',
    reservation_date TEXT    NOT NULL,
    reservation_time TEXT    NOT NULL,
    guests           INTEGER NOT NULL DEFAULT 2 CHECK (guests >= 1 AND guests <= 30),
    notes            TEXT    DEFAULT '',
    status           TEXT    NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'confirmed', 'attended', 'cancelled')),
    created_at       TEXT    NOT NULL DEFAULT (datetime('now', 'localtime')),
    updated_at       TEXT    NOT NULL DEFAULT (datetime('now', 'localtime'))
);

CREATE TABLE IF NOT EXISTS business_hours (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    day_of_week INTEGER NOT NULL UNIQUE CHECK (day_of_week BETWEEN 1 AND 7),
    day_name    TEXT    NOT NULL,
    open_time   TEXT    DEFAULT '07:30',
    close_time  TEXT    DEFAULT '21:00',
    is_closed   INTEGER NOT NULL DEFAULT 0,
    sort        INTEGER NOT NULL DEFAULT 0
);

CREATE INDEX IF NOT EXISTS idx_banners_kind ON banners(kind, active, sort);
CREATE INDEX IF NOT EXISTS idx_categories_active ON categories(active, sort);
CREATE INDEX IF NOT EXISTS idx_products_category ON products(category_id, active);
CREATE INDEX IF NOT EXISTS idx_products_featured ON products(featured, active);
CREATE INDEX IF NOT EXISTS idx_product_images_product ON product_images(product_id, sort);
CREATE INDEX IF NOT EXISTS idx_orders_status ON orders(status, created_at);
CREATE INDEX IF NOT EXISTS idx_orders_customer ON orders(customer_id);
CREATE INDEX IF NOT EXISTS idx_orders_code ON orders(code);
CREATE INDEX IF NOT EXISTS idx_order_items_order ON order_items(order_id);
CREATE INDEX IF NOT EXISTS idx_order_items_product ON order_items(product_id);
CREATE INDEX IF NOT EXISTS idx_reservations_date ON reservations(reservation_date, status);
CREATE INDEX IF NOT EXISTS idx_promotions_active ON promotions(active, featured, sort);
