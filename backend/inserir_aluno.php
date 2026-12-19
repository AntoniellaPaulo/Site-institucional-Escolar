<?php
require_once __DIR__ . '/../config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../frontend/matriculas.html');
    exit;
}

$tipo_pedido       = trim($_POST['tipoPedido'] ?? 'Matrícula');
$nome_aluno        = trim($_POST['nomeAluno'] ?? $_POST['nome_aluno'] ?? '');
$data_nascimento   = trim($_POST['dataNascimento'] ?? $_POST['data_nascimento'] ?? '');
$encarregado       = trim($_POST['encarregado'] ?? '');
$telefone          = trim($_POST['telefone'] ?? '');
$morada            = trim($_POST['morada'] ?? '');
$classe_pretendida = trim($_POST['classePretendida'] ?? $_POST['classe_pretendida'] ?? '');
$classe_anterior   = trim($_POST['classeAnteriorRegistro'] ?? '');
$escola_anterior   = trim($_POST['escolaAnterior'] ?? $_POST['escola_anterior'] ?? '');
$observacoes       = trim($_POST['observacoes'] ?? '');

if (!in_array($tipo_pedido, ['Matrícula', 'Confirmação'], true)) {
    $tipo_pedido = 'Matrícula';
}

$eConfirmacao = ($tipo_pedido === 'Confirmação');

if ($nome_aluno === '' || $encarregado === '' || $telefone === '') {
    die('Erro: preencha todos os campos obrigatórios.');
}

if (!$eConfirmacao) {
    if ($data_nascimento === '' || $classe_pretendida === '') {
        die('Erro: informe data de nascimento e classe pretendida para nova matrícula.');
    }
} else {
    if ($classe_anterior === '') {
        $stmtHist = $pdo->prepare(
            'SELECT classe_pretendida FROM matriculas WHERE LOWER(nome_aluno) = LOWER(:nome) ORDER BY id DESC LIMIT 1'
        );
        $stmtHist->execute([':nome' => $nome_aluno]);
        $classe_anterior = (string) ($stmtHist->fetchColumn() ?: 'Não informada');
    }
    $classe_pretendida = $classe_anterior;
}

$dataNascimentoDb = (!$eConfirmacao && $data_nascimento !== '') ? $data_nascimento : null;

$nomeFicheiro = null;
if (!$eConfirmacao && isset($_FILES['documento']) && $_FILES['documento']['error'] === UPLOAD_ERR_OK) {
    $pastaUploads = __DIR__ . '/../uploads';
    if (!is_dir($pastaUploads) && !mkdir($pastaUploads, 0775, true) && !is_dir($pastaUploads)) {
        die('Erro: não foi possível criar a pasta uploads.');
    }

    $extensao = strtolower(pathinfo($_FILES['documento']['name'], PATHINFO_EXTENSION));
    $permitidas = ['pdf', 'jpg', 'jpeg', 'png'];

    if (!in_array($extensao, $permitidas, true)) {
        die('Formato de ficheiro não permitido. Envie PDF, JPG ou PNG.');
    }

    $nomeFicheiro = uniqid('doc_', true) . '.' . $extensao;
    if (!move_uploaded_file($_FILES['documento']['tmp_name'], $pastaUploads . '/' . $nomeFicheiro)) {
        die('Erro ao guardar o documento. Verifique as permissões da pasta uploads.');
    }
}

try {
    $sql = 'INSERT INTO matriculas
            (tipo_pedido, estado, nome_aluno, data_nascimento, documento, encarregado, telefone, morada, classe_pretendida, classe_anterior, escola_anterior, observacoes)
            VALUES
            (:tipo_pedido, :estado, :nome_aluno, :data_nascimento, :documento, :encarregado, :telefone, :morada, :classe_pretendida, :classe_anterior, :escola_anterior, :observacoes)';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':tipo_pedido'       => $tipo_pedido,
        ':estado'            => 'Pendente',
        ':nome_aluno'        => $nome_aluno,
        ':data_nascimento'   => $dataNascimentoDb,
        ':documento'         => $nomeFicheiro,
        ':encarregado'       => $encarregado,
        ':telefone'          => $telefone,
        ':morada'            => $eConfirmacao ? '' : $morada,
        ':classe_pretendida' => $classe_pretendida,
        ':classe_anterior'   => $eConfirmacao ? $classe_anterior : null,
        ':escola_anterior'   => $eConfirmacao ? '' : $escola_anterior,
        ':observacoes'       => $observacoes,
    ]);

    header('Location: ../frontend/matriculas.html?sucesso=1');
    exit;
} catch (Throwable $e) {
    http_response_code(500);
    die('Erro ao registar o pedido: ' . htmlspecialchars($e->getMessage()));
}