<?php

namespace OrangeLoja;

use PDO;
use PDOException;

/**
 * Conexão PDO com o banco da loja (singleton).
 */
class Db
{
    private static ?PDO $pdo = null;

    public static function get(): PDO
    {
        if (self::$pdo === null) {
            $cfg = (array) $GLOBALS['lojaConfig']['db'];
            $driver = $cfg['driver'] ?? 'mysql';
            try {
                if ($driver === 'sqlite') {
                    // Modo demonstração/testes: banco SQLite em arquivo
                    $file = $cfg['path'] ?? (__DIR__ . '/../demo/demo.sqlite');
                    if (!is_dir(dirname($file))) {
                        mkdir(dirname($file), 0775, true);
                    }
                    self::$pdo = new PDO('sqlite:' . $file, null, null, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]);
                    self::$pdo->exec('PRAGMA foreign_keys = ON');
                    return self::$pdo;
                }
                $dsn = sprintf(
                    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                    $cfg['host'],
                    (int) ($cfg['port'] ?? 3306),
                    $cfg['name'],
                    $cfg['charset'] ?? 'utf8mb4'
                );
                self::$pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                exit('Erro de conexão com o banco de dados da loja. Verifique o config.php.');
            }
        }
        return self::$pdo;
    }

    /** Driver ativo: 'mysql' (produção) ou 'sqlite' (demonstração/testes). */
    public static function driver(): string
    {
        return (string) (($GLOBALS['lojaConfig']['db']['driver'] ?? 'mysql'));
    }

    public static function one(string $sql, array $params = []): ?array
    {
        $stmt = self::get()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function all(string $sql, array $params = []): array
    {
        $stmt = self::get()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function run(string $sql, array $params = []): int
    {
        $stmt = self::get()->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public static function lastId(): int
    {
        return (int) self::get()->lastInsertId();
    }
}
