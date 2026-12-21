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


if ($nome_aluno === '' || $encarregado === '' || $telefone === '' || $classe_pretendida === '') {
    header('Location: ../frontend/matriculas.html?erro=campos');
    exit;
}

if ($tipo_pedido === 'Matrícula' && $data_nascimento === '') {
    header('Location: ../frontend/matriculas.html?erro=campos');
    exit;
}

$data_nascimento_bd = $data_nascimento !== '' ? $data_nascimento : null;

$nomeFicheiro = null;
if (isset($_FILES['documento']) && $_FILES['documento']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['documento']['error'] !== UPLOAD_ERR_OK) {
        header('Location: ../frontend/matriculas.html?erro=upload');
        exit;
    }

    
    $tamanhoMaximo = 5 * 1024 * 1024;
    if ($_FILES['documento']['size'] > $tamanhoMaximo) {
        header('Location: ../frontend/matriculas.html?erro=tamanho');
        exit;
    }

    $extensao = strtolower(pathinfo($_FILES['documento']['name'], PATHINFO_EXTENSION));
    $extensoesPermitidas = ['pdf', 'jpg', 'jpeg', 'png'];

    if (!in_array($extensao, $extensoesPermitidas, true)) {
        header('Location: ../frontend/matriculas.html?erro=formato');
        exit;
    }

    
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeReal = $finfo->file($_FILES['documento']['tmp_name']);
    $mimesPermitidos = ['application/pdf', 'image/jpeg', 'image/png'];

    if (!in_array($mimeReal, $mimesPermitidos, true)) {
        header('Location: ../frontend/matriculas.html?erro=formato');
        exit;
    }

    $pastaUploads = __DIR__ . '/../uploads';
    if (!is_dir($pastaUploads)) {
        mkdir($pastaUploads, 0775, true);
    }

    $nomeFicheiro = uniqid('doc_', true) . '.' . $extensao;
    if (!move_uploaded_file($_FILES['documento']['tmp_name'], $pastaUploads . '/' . $nomeFicheiro)) {
        error_log('Falha ao mover ficheiro de upload para ' . $pastaUploads);
        header('Location: ../frontend/matriculas.html?erro=upload');
        exit;
    }
}

try {
    $sql = 'INSERT INTO matriculas
            (tipo_pedido, estado, nome_aluno, data_nascimento, documento, encarregado, telefone, morada, classe_pretendida, escola_anterior, observacoes)
            VALUES
            (:tipo_pedido, "Pendente", :nome_aluno, :data_nascimento, :documento, :encarregado, :telefone, :morada, :classe_pretendida, :escola_anterior, :observacoes)';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':tipo_pedido'       => $tipo_pedido,
        ':nome_aluno'        => $nome_aluno,
        ':data_nascimento'   => $data_nascimento_bd,
        ':documento'         => $nomeFicheiro,
        ':encarregado'       => $encarregado,
        ':telefone'          => $telefone,
        ':morada'            => $morada,
        ':classe_pretendida' => $classe_pretendida,
        ':escola_anterior'   => $escola_anterior,
        ':observacoes'       => $observacoes,
    ]);

    header('Location: ../frontend/matriculas.html?sucesso=1');
    exit;
} catch (PDOException $e) {
    error_log('Erro ao gravar matrícula: ' . $e->getMessage());
    header('Location: ../frontend/matriculas.html?erro=sistema');
    exit;
}