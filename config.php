<?php

const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'office_app';
const DB_USER = 'root';
const DB_PASS = 'deneme';

function db(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $serverDsn = sprintf(
            'mysql:host=%s;port=%d;charset=utf8mb4',
            DB_HOST,
            DB_PORT
        );

        $server = new PDO($serverDsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        $database = str_replace('`', '``', DB_NAME);
        $server->exec(sprintf(
            'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
            $database
        ));

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            DB_HOST,
            DB_PORT,
            DB_NAME
        );

        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    return $pdo;
}

function ensure_schema(): void {
    $sql = <<<SQL
CREATE TABLE IF NOT EXISTS office_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    datetime DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data JSON NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL;

    db()->exec($sql);
}
