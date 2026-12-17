<?php
require_once __DIR__ . '/../config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../frontend/matriculas.html');
    exit;
}

$nome_aluno        = trim($_POST['nome_aluno'] ?? $_POST['nomeAluno'] ?? '');
$data_nascimento   = trim($_POST['data_nascimento'] ?? $_POST['dataNascimento'] ?? '');
$encarregado       = trim($_POST['encarregado'] ?? '');
$telefone          = trim($_POST['telefone'] ?? '');
$morada            = trim($_POST['morada'] ?? '');
$classe_pretendida = trim($_POST['classe_pretendida'] ?? $_POST['classePretendida'] ?? '');
$escola_anterior   = trim($_POST['escola_anterior'] ?? $_POST['escolaAnterior'] ?? '');
$observacoes       = trim($_POST['observacoes'] ?? '');

if ($nome_aluno === '' || $data_nascimento === '' || $encarregado === '' || $telefone === '' || $classe_pretendida === '') {
    die('Preencha todos os campos obrigatórios (*). <a href="../frontend/matriculas.html">Voltar</a>');
}

$documentoNome = '';
if (!empty($_FILES['documento']['name']) && $_FILES['documento']['error'] === UPLOAD_ERR_OK) {
    $pastaUploads = __DIR__ . '/../uploads';
    if (!is_dir($pastaUploads)) {
        mkdir($pastaUploads, 0775, true);
    }

    $ext = strtolower(pathinfo($_FILES['documento']['name'], PATHINFO_EXTENSION));
    $permitidas = ['pdf', 'jpg', 'jpeg', 'png'];
    if (in_array($ext, $permitidas, true)) {
        $documentoNome = uniqid('doc_', true) . '.' . $ext;
        move_uploaded_file($_FILES['documento']['tmp_name'], $pastaUploads . '/' . $documentoNome);
    }
}

$sql = "INSERT INTO matriculas
        (nome_aluno, data_nascimento, encarregado, telefone, morada, classe_pretendida, escola_anterior, observacoes, documento)
        VALUES
        (:nome_aluno, :data_nascimento, :encarregado, :telefone, :morada, :classe_pretendida, :escola_anterior, :observacoes, :documento)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':nome_aluno'        => $nome_aluno,
    ':data_nascimento'   => $data_nascimento,
    ':encarregado'       => $encarregado,
    ':telefone'          => $telefone,
    ':morada'            => $morada,
    ':classe_pretendida' => $classe_pretendida,
    ':escola_anterior'   => $escola_anterior,
    ':observacoes'       => $observacoes,
    ':documento'         => $documentoNome,
]);

header('Location: ../frontend/matriculas.html?sucesso=1');
exit;