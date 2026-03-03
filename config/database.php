<?php


$dsn = "{$_ENV['DB_DRIVER']}:host={$_ENV['DB_HOST']};port={$_ENV['DB_PORT']}";
$db_name = $_ENV['DB_DATABASE'];

try {

    $pdo = new PDO($dsn, $_ENV['DB_USER'], $_ENV['DB_PASS']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");

    $pdo->exec("USE $db_name;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS pessoa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL
) ENGINE=InnoDB;");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS filho (
    id_filho INT AUTO_INCREMENT PRIMARY KEY,
    id_pessoa INT NOT NULL,
    nome VARCHAR(255) NOT NULL,
    CONSTRAINT fk_pessoa_filho FOREIGN KEY (id_pessoa) REFERENCES pessoa(id) ON DELETE CASCADE
) ENGINE=InnoDB;");

    return $pdo;
} catch (PDOException $e) {
    throw new RuntimeException("Erro na conexão ou criação do banco: " . $e->getMessage());
}
