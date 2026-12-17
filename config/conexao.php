<?php
$host = 'localhost';
$db   = 'escola_nova_esperanca';
$user = 'root';
$pass = ''; // No XAMPP por padrão a senha do root é vazia

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Erro na ligação à base de dados: ' . $e->getMessage());
}