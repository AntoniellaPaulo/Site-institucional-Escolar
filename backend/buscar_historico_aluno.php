<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/conexao.php';

$nome = trim($_GET['nome'] ?? '');
if ($nome === '' || mb_strlen($nome) < 3) {
    echo json_encode(['encontrado' => false]);
    exit;
}

$stmt = $pdo->prepare(
    'SELECT classe_pretendida, estado, tipo_pedido, criado_em
     FROM matriculas
     WHERE LOWER(nome_aluno) LIKE LOWER(:nome)
     ORDER BY id DESC
     LIMIT 1'
);
$stmt->execute([':nome' => '%' . $nome . '%']);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    echo json_encode(['encontrado' => false]);
    exit;
}

echo json_encode([
    'encontrado'      => true,
    'classe_anterior' => $row['classe_pretendida'] ?? '',
    'estado_anterior' => $row['estado'] ?? '',
    'tipo_anterior'   => $row['tipo_pedido'] ?? '',
]);