<?php

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);
ini_set('log_errors', '1');

if (!function_exists('carregarEnv')) {
    function carregarEnv(string $caminho): void
    {
        if (!is_file($caminho) || !is_readable($caminho)) {
            return;
        }

        $linhas = file($caminho, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($linhas === false) {
            return;
        }

        foreach ($linhas as $linha) {
            $linha = trim($linha);
            if ($linha === '' || str_starts_with($linha, '#')) {
                continue;
            }

            $partes = explode('=', $linha, 2);
            if (count($partes) !== 2) {
                continue;
            }

            $chave = trim($partes[0]);
            $valor = trim($partes[1]);
            $valor = trim($valor, "\"'");

            if ($chave !== '') {
                $_ENV[$chave] = $valor;
                @putenv("{$chave}={$valor}");
            }
        }
    }
}

carregarEnv(__DIR__ . '/../.env');

$host   = $_ENV['DB_HOST'] ?? (getenv('DB_HOST') ?: 'localhost');
$port   = $_ENV['DB_PORT'] ?? (getenv('DB_PORT') ?: '3306');
$dbname = $_ENV['DB_NAME'] ?? (getenv('DB_NAME') ?: 'escola_nova_esperanca');
$user   = $_ENV['DB_USER'] ?? (getenv('DB_USER') ?: 'root');
$pass   = $_ENV['DB_PASS'] ?? (getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

try {
    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    error_log('Erro de ligação à base de dados: ' . $e->getMessage());
    http_response_code(503);
    exit('O sistema está temporariamente indisponível. Por favor, tente novamente mais tarde.');
}