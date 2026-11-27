<?php
declare(strict_types=1);

$host = 'localhost';
$db   = 'vivasangue';
$user = 'root';
$pass = 'Senai@118';          // no XAMPP o padrão é senha vazia
$charset = 'utf8mb4';

const MOSTRAR_ERROS = true; // coloque false ao publicar o site de verdade

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Conecta ao servidor, cria o banco se não existir e garante as tabelas.
    $pdo = new PDO("mysql:host=$host;charset=$charset", $user, $pass, $options);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$db`");

    require_once __DIR__ . '/schema.php';
    garantirEsquema($pdo, $db);
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Não foi possível conectar ao banco de dados. Verifique se o MySQL está ligado e se usuário/senha em config/database.php estão corretos.';
    if (MOSTRAR_ERROS) {
        echo '<br><small>Detalhe técnico: ' . htmlspecialchars($e->getMessage()) . '</small>';
    }
    exit;
}
