<?php
declare(strict_types=1);

final class Db {
    private static ?PDO $pdo = null;

    public static function pdo(): PDO {
        if (self::$pdo === null) {
            $c = require ROOT_PATH . '/config/database.php';
            $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset={$c['charset']}";
            self::$pdo = new PDO($dsn, $c['user'], $c['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
        return self::$pdo;
    }
    public static function all(string $sql, array $p = []): array {
        $s = self::pdo()->prepare($sql); $s->execute($p); return $s->fetchAll();
    }
    public static function one(string $sql, array $p = []): ?array {
        $s = self::pdo()->prepare($sql); $s->execute($p); $r = $s->fetch(); return $r ?: null;
    }
    public static function val(string $sql, array $p = []) {
        $s = self::pdo()->prepare($sql); $s->execute($p); $v = $s->fetchColumn(); return $v === false ? null : $v;
    }
    public static function run(string $sql, array $p = []): int {
        $s = self::pdo()->prepare($sql); $s->execute($p); return $s->rowCount();
    }
    public static function insert(string $table, array $data): int {
        $cols = array_keys($data);
        $sql = "INSERT INTO `$table` (`" . implode('`,`', $cols) . "`) VALUES (" . implode(',', array_fill(0, count($cols), '?')) . ")";
        self::run($sql, array_values($data));
        return (int) self::pdo()->lastInsertId();
    }
    public static function update(string $table, int $id, array $data): void {
        if (!$data) return;
        $set = implode(',', array_map(fn($c) => "`$c`=?", array_keys($data)));
        self::run("UPDATE `$table` SET $set WHERE id=?", [...array_values($data), $id]);
    }
}
