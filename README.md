# Cafetería Aroma — Sistema Web y Panel Administrativo

Sistema web profesional para una cafetería, construido en **PHP 8 (MVC ligero con PDO)**, **SQLite** y **Tailwind CSS**.

## Funcionalidades

### Sitio público
- **Inicio (`/`)**: Hero editable, categorías con imagen, productos destacados, promociones/combos, sección "Nosotros", formulario de reservas, datos de contacto y horarios.
- **Menú completo (`/menu`)**: Filtro por categoría, búsqueda, ordenamiento, disponibilidad y botón para agregar al carrito (bloquea productos agotados).
- **Detalle de producto (`/menu/{id}`)**: Galería de imágenes, tiempo de preparación, control de stock y selector de cantidad.
- **Promociones y combos (`/promociones`)**: Códigos promocionales copiables y combos con productos incluidos.
- **Nosotros (`/nosotros`)**: Historia, filosofía, ambiente y horarios editables desde administración.
- **Reservas (`/reservas`)**: Solicitud de reserva de mesa con validación y persistencia en SQLite.
- **Contacto (`/contacto`)**: Dirección, teléfono, WhatsApp, correo, redes sociales, horarios y mapa embebido opcional.
- **Carrito y checkout (`/checkout`)**: Persistencia en `localStorage`, validación contra el servidor (precios/stock/agotados), códigos promocionales, métodos de entrega (`dine_in`, `pickup`, `delivery`), métodos de pago configurables y generación de código único de seguimiento.
- **Seguimiento de pedido (`/pedido/{code}`)**: Estado actual, línea de tiempo y resumen histórico del pedido.

### Panel administrativo (`/admin`)
- **Dashboard**: KPIs reales desde SQLite (ingresos del día/mes, ventas del día, pedidos pendientes/completados, productos más vendidos, reservas próximas y poco stock).
- **Pedidos**: Filtros, detalle histórico, transiciones de estado válidas, estado de pago e historial de cambios.
- **Productos y menú**: CRUD completo, categorías, múltiples imágenes (con imagen principal), control de stock opcional, tiempo de preparación, búsqueda/filtros y toggles rápidos.
- **Categorías**: CRUD completo con imagen, orden y estado.
- **Clientes**: Deduplicados automáticamente por teléfono desde los pedidos realizados, con total comprado e historial.
- **Reservas**: Listado filtrable, creación manual y cambios de estado (`pending`, `confirmed`, `attended`, `cancelled`).
- **Promociones**: Combos, porcentajes y descuentos fijos, códigos promocionales y fechas de vigencia.
- **Banners y contenido visual**: CRUD de banners con imagen y video opcional.
- **Gestión de horarios**: Horario por día de la semana (lunes a domingo).
- **Configuración del sitio**: Nombre, logo, eslogan, colores principales, moneda, QR de pago, contacto, WhatsApp, redes sociales, métodos de pago, sección "Nosotros" y mapa embebido.

## Requisitos
- PHP 8.1+ con extensión `pdo_sqlite` (y recomendado `fileinfo`).
- Node.js 18+ (para compilar Tailwind CSS).

## Instalación y ejecución

1. **Compilar estilos Tailwind**:
   ```bash
   npm install
   npm run build:css
   ```

2. **Configuración**: revisa `.env` (o copia `.env.example` a `.env`).
   - `DB_PATH`: ruta del archivo SQLite. Por defecto usa `database/db_cafeteria.sqlite` (independiente de la base original `db_personal.sqlite`).
   - `ADMIN_USER` / `ADMIN_PASS`: credenciales del panel administrativo.

3. **Inicializar la base de datos** (crea tablas y siembra catálogo/configuración sin datos operativos falsos):
   ```bash
   php database/init.php
   ```
   Para reiniciar en desarrollo una base independiente:
   ```bash
   php database/init.php --fresh
   ```
   *(Incluye protección para no sobrescribir `db_personal.sqlite` ni `db.sqlite`.)*

4. **Iniciar el servidor local**:
   ```bash
   php -S localhost:8000 -t public public/router.php
   ```
   O en Windows ejecuta `serve.bat`.

5. **Accesos**:
   - Sitio público: http://localhost:8000
   - Panel admin: http://localhost:8000/admin

## Credenciales administrativas locales
Definidas en `.env`:
- Usuario: `admin`
- Contraseña: ver `ADMIN_PASS` en `.env` (actualmente `admin123` en el entorno local; `aroma2026` en `.env.example`).

> Cambia las credenciales en `.env` antes de desplegar en producción.

## Respaldo de bases originales
Las bases originales `database/db_personal.sqlite` y `database/db.sqlite` no fueron modificadas ni eliminadas, y se crearon copias de respaldo con marca de tiempo en `database/backup_*.sqlite`.
