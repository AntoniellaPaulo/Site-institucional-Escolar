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
$escola_anterior   = trim($_POST['escolaAnterior'] ?? $_POST['escola_anterior'] ?? '');
$observacoes       = trim($_POST['observacoes'] ?? '');

if (!in_array($tipo_pedido, ['Matrícula', 'Confirmação'], true)) {
    $tipo_pedido = 'Matrícula';
}

$eConfirmacao = ($tipo_pedido === 'Confirmação');

if ($nome_aluno === '' || $encarregado === '' || $telefone === '' || $classe_pretendida === '') {
    die('Erro: preencha todos os campos obrigatórios.');
}
if (!$eConfirmacao && $data_nascimento === '') {
    die('Erro: informe a data de nascimento para nova matrícula.');
}

$dataNascimentoDb = $data_nascimento !== '' ? $data_nascimento : null;

$nomeFicheiro = null;
if (!$eConfirmacao && isset($_FILES['documento']) && $_FILES['documento']['error'] === UPLOAD_ERR_OK) {
    $pastaUploads = __DIR__ . '/../uploads';
    if (!is_dir($pastaUploads)) {
        mkdir($pastaUploads, 0775, true);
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

$sql = 'INSERT INTO matriculas
        (tipo_pedido, estado, nome_aluno, data_nascimento, documento, encarregado, telefone, morada, classe_pretendida, escola_anterior, observacoes)
        VALUES
        (:tipo_pedido, "Pendente", :nome_aluno, :data_nascimento, :documento, :encarregado, :telefone, :morada, :classe_pretendida, :escola_anterior, :observacoes)';

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':tipo_pedido'       => $tipo_pedido,
    ':nome_aluno'        => $nome_aluno,
    ':data_nascimento'   => $dataNascimentoDb,
    ':documento'         => $nomeFicheiro,
    ':encarregado'       => $encarregado,
    ':telefone'          => $telefone,
    ':morada'            => $eConfirmacao ? '' : $morada,
    ':classe_pretendida' => $classe_pretendida,
    ':escola_anterior'   => $eConfirmacao ? '' : $escola_anterior,
    ':observacoes'       => $observacoes,
]);

header('Location: ../frontend/matriculas.html?sucesso=1');
exit;