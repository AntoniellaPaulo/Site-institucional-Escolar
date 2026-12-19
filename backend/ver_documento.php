<?php
session_start();
if (empty($_SESSION['gestor_id'])) {
    http_response_code(403);
    exit('Acesso negado.');
}

$arquivo = basename($_GET['f'] ?? '');
if ($arquivo === '' || !preg_match('/^doc_[a-zA-Z0-9._-]+\.(pdf|jpg|jpeg|png)$/', $arquivo)) {
    http_response_code(400);
    exit('Ficheiro inválido.');
}

$caminho = __DIR__ . '/../uploads/' . $arquivo;
if (!is_file($caminho)) {
    http_response_code(404);
    exit('Documento não encontrado no servidor.');
}

$ext = strtolower(pathinfo($caminho, PATHINFO_EXTENSION));
$mimes = [
    'pdf'  => 'application/pdf',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
];

header('Content-Type: ' . ($mimes[$ext] ?? 'application/octet-stream'));
header('Content-Disposition: inline; filename="' . $arquivo . '"');
header('X-Content-Type-Options: nosniff');
readfile($caminho);
exit;