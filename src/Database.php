<?php

declare(strict_types=1);

namespace App;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Conexión única (singleton) a SQLite mediante PDO con inicialización segura del esquema.
 */
final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $path = (string) config('database.path');
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        try {
            $pdo = new PDO('sqlite:' . $path);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $pdo->exec('PRAGMA foreign_keys = ON');
            $pdo->exec('PRAGMA journal_mode = WAL');
            $pdo->exec('PRAGMA busy_timeout = 5000');
        } catch (PDOException $e) {
            throw new RuntimeException('No se pudo abrir la base de datos: ' . $e->getMessage(), 0, $e);
        }

        self::$pdo = $pdo;
        return self::$pdo;
    }

    public static function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = self::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function all(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function first(string $sql, array $params = []): ?array
    {
        $row = self::query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function execute(string $sql, array $params = []): bool
    {
        return self::query($sql, $params)->rowCount() >= 0;
    }

    public static function lastId(): int
    {
        return (int) self::connection()->lastInsertId();
    }

    /**
     * Ejecuta una operación atómica dentro de una transacción PDO.
     *
     * @template T
     * @param callable(PDO):T $callback
     * @return T
     */
    public static function transaction(callable $callback): mixed
    {
        $pdo = self::connection();
        $started = !$pdo->inTransaction();
        if ($started) {
            $pdo->beginTransaction();
        }
        try {
            $result = $callback($pdo);
            if ($started) {
                $pdo->commit();
            }
            return $result;
        } catch (\Throwable $e) {
            if ($started && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Garantiza que todas las tablas e índices del esquema de cafetería existan sin eliminar datos.
     */
    public static function ensureSchema(): void
    {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        $pdo = self::connection();
        $required = [
            'settings', 'banners', 'categories', 'products', 'product_images',
            'customers', 'promotions', 'promotion_products', 'orders',
            'order_items', 'order_status_history', 'reservations', 'business_hours',
        ];
        $existing = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);
        $missing = array_diff($required, $existing);

        if (!empty($missing)) {
            $schemaFile = BASE_PATH . '/database/schema.sql';
            if (is_file($schemaFile)) {
                $sql = file_get_contents($schemaFile);
                if ($sql !== false) {
                    $pdo->exec($sql);
                }
            }
        }

        // Asegura horarios base si la tabla está vacía.
        $hoursCount = (int) $pdo->query('SELECT COUNT(*) FROM business_hours')->fetchColumn();
        if ($hoursCount === 0) {
            $days = [
                [1, 'Lunes', '07:30', '21:00', 0],
                [2, 'Martes', '07:30', '21:00', 0],
                [3, 'Miércoles', '07:30', '21:00', 0],
                [4, 'Jueves', '07:30', '21:00', 0],
                [5, 'Viernes', '07:30', '22:00', 0],
                [6, 'Sábado', '08:00', '22:00', 0],
                [7, 'Domingo', '08:30', '20:00', 0],
            ];
            $stmt = $pdo->prepare(
                'INSERT OR IGNORE INTO business_hours (day_of_week, day_name, open_time, close_time, is_closed, sort)
                 VALUES (:dow, :name, :open, :close, :closed, :sort)'
            );
            foreach ($days as [$dow, $name, $open, $close, $closed]) {
                $stmt->execute([
                    'dow' => $dow,
                    'name' => $name,
                    'open' => $open,
                    'close' => $close,
                    'closed' => $closed,
                    'sort' => $dow,
                ]);
            }
        }
    }
}
