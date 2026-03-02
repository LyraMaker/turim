<?php


$dsn = "{$_ENV['DB_DRIVER']}:host={$_ENV['DB_HOST']};port={$_ENV['DB_PORT']}";
$db_name = $_ENV['DB_DATABASE'];

try {
   
    $pdo = new PDO($dsn, $_ENV['DB_USER'], $_ENV['DB_PASS']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");

    $pdo->exec("USE $db_name;");

    return $pdo;

} catch (PDOException $e) {
    throw new RuntimeException("Erro na conexão ou criação do banco: " . $e->getMessage());
}