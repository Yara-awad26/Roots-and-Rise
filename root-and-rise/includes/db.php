<?php
/**
 * includes/db.php
 * --------------------------------------------------------------------------
 * One PDO connection for the whole request. Every query in the models uses
 * prepared statements (?), so user input can never change the SQL.
 * Owner: Member 1.
 */

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }
    global $rr_config;
    try {
        $pdo = new PDO($rr_config['db_dsn'], $rr_config['db_user'], $rr_config['db_pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
            $pdo->exec('PRAGMA foreign_keys = ON');
        }
    } catch (PDOException $error) {
        http_response_code(500);
        exit('تعذّر الاتصال بقاعدة البيانات. تأكدي من تشغيل MySQL في XAMPP واستيراد ملفي schema.sql و seed.sql، ومن بيانات الاتصال في config/config.php.');
    }
    return $pdo;
}

// All rows of a SELECT
function db_all(string $sql, array $params = []): array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// One row of a SELECT, or null
function db_one(string $sql, array $params = []): ?array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row === false ? null : $row;
}

// INSERT / UPDATE / DELETE. Returns the number of affected rows.
function db_run(string $sql, array $params = []): int
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

// INSERT and return the new id
function db_insert(string $sql, array $params = []): int
{
    db_run($sql, $params);
    return (int) db()->lastInsertId();
}
