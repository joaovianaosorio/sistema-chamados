<?php
$host = '127.0.0.1';
$db   = 'sistema_chamados';
$user = 'root'; // O seu utilizador do XAMPP
$pass = '';     // Sem palavra-passe no XAMPP, conforme configurámos

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false, // Essencial para segurança PDO
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>