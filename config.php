<?php
// config.php - ajuste as credenciais do banco antes de usar
declare(strict_types=1);
session_start();

// -> Edite estas linhas com seus dados MySQL
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'cadastro_db');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Erro ao conectar ao MySQL: ' . htmlspecialchars($e->getMessage()));
}
?>