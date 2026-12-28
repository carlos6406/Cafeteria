#!/bin/sh
set -eu

# Garantizar carpetas de subidas con permisos de escritura para Apache (www-data)
mkdir -p \
    /var/www/html/public/assets/uploads/seed \
    /var/www/html/public/assets/uploads/banners \
    /var/www/html/public/assets/uploads/categories \
    /var/www/html/public/assets/uploads/products \
    /var/www/html/public/assets/uploads/promotions \
    /var/www/html/public/assets/uploads/settings \
    /var/www/html/public/assets/uploads/sections \
    /var/www/html/storage

chown -R www-data:www-data /var/www/html/public/assets/uploads /var/www/html/storage

# Resolver la ruta real de SQLite respetando DB_PATH (útil con Render Persistent Disk)
DB_FILE="$(php -r "\$c = require '/var/www/html/config/config.php'; echo \$c['database']['path'];")"
DB_DIR="$(dirname "$DB_FILE")"
mkdir -p "$DB_DIR"
chown -R www-data:www-data "$DB_DIR"

# Inicializar esquema y datos iniciales solo si la base está vacía (idempotente, sin duplicar)
su -s /bin/sh www-data -c "php /var/www/html/database/init.php"

# Adaptar Apache al puerto asignado por Render (por defecto 80)
PORT="${PORT:-80}"
if [ "$PORT" != "80" ]; then
    sed -ri "s/^Listen [0-9]+$/Listen ${PORT}/" /etc/apache2/ports.conf
    sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
fi

exec apache2-foreground
