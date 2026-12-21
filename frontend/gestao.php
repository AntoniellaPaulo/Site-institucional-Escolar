<?php
session_start();
require_once __DIR__ . '/../config/conexao.php';

$erroLogin = '';
$msgSucesso = '';
$msgErro = '';

$mensagens = [
    'criado'          => 'Comunicado publicado com sucesso.',
    'apagado'         => 'Comunicado removido com sucesso.',
    'matricula_ok'    => 'Decisão registada com auditoria.',
    'bloqueado'       => 'Ação bloqueada: decisão já finalizada ou reservada ao Administrador.',
    'prof_criado'     => 'Professor adicionado com sucesso.',
    'prof_apagado'    => 'Professor removido com sucesso.',
    'aluno_criado'    => 'Melhor aluno divulgado na página inicial.',
    'aluno_apagado'   => 'Registo de melhor aluno removido.',
    'gestor_criado'   => 'Novo semi-gestor criado com sucesso.',
    'gestor_apagado'  => 'Semi-gestor removido com sucesso.',
];
if (isset($_GET['msg'], $mensagens[$_GET['msg']])) {
    if ($_GET['msg'] === 'bloqueado') {
        $msgErro = $mensagens[$_GET['msg']];
    } else {
        $msgSucesso = $mensagens[$_GET['msg']];
    }
}

if (isset($_GET['sair'])) {
    session_unset();
    session_destroy();
    header('Location: gestao.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'login') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha   = $_POST['senha'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM utilizadores WHERE usuario = :usuario AND ativo = 1 LIMIT 1');
    $stmt->execute([':usuario' => $usuario]);
    $gestor = $stmt->fetch();

    if ($gestor && password_verify($senha, $gestor['senha'])) {
        session_regenerate_id(true);
        $_SESSION['gestor_id']    = (int) $gestor['id'];
        $_SESSION['gestor_nome']  = $gestor['nome'];
        $_SESSION['gestor_cargo'] = $gestor['cargo'];
        header('Location: gestao.php');
        exit;
    }

    $erroLogin = 'Utilizador ou palavra-passe incorretos.';
}

$autenticado = false;
$isAdmin     = false;
$cargoAtual  = 'secretaria';
$gestorId    = 0;
$gestorNome  = '';

if (!empty($_SESSION['gestor_id'])) {
    $stmtSess = $pdo->prepare('SELECT id, nome, cargo, ativo FROM utilizadores WHERE id = :id LIMIT 1');
    $stmtSess->execute([':id' => (int) $_SESSION['gestor_id']]);
    $gestorAtivo = $stmtSess->fetch(PDO::FETCH_ASSOC);

    if ($gestorAtivo && (int) $gestorAtivo['ativo'] === 1) {
        $autenticado = true;
        $gestorId    = (int) $gestorAtivo['id'];
        $gestorNome  = (string) $gestorAtivo['nome'];
        $cargoAtual  = (string) ($gestorAtivo['cargo'] ?? 'secretaria');
        $isAdmin     = ($cargoAtual === 'admin');

        $_SESSION['gestor_id']    = $gestorId;
        $_SESSION['gestor_nome']  = $gestorNome;
        $_SESSION['gestor_cargo'] = $cargoAtual;
    } else {
        session_unset();
        session_destroy();
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' || isset($_GET['apagar']) || isset($_GET['apagar_prof']) || isset($_GET['apagar_aluno']) || isset($_GET['apagar_gestor'])) {
            header('Location: gestao.php');
            exit;
        }
    }
}

$comunicados    = [];
$matriculas     = [];
$professores    = [];
$melhoresAlunos = [];
$utilizadores   = [];

if ($autenticado) {
    $acao = $_POST['acao'] ?? '';

    // 1. Decisão de matrícula/confirmação com trava hierárquica e auditoria
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $acao === 'estado_matricula') {
        $idMat      = (int) ($_POST['id_matricula'] ?? 0);
        $novoEstado = $_POST['estado'] ?? '';

        if ($idMat > 0 && in_array($novoEstado, ['Aprovada', 'Rejeitada', 'Pendente'], true)) {
            $sel = $pdo->prepare('SELECT estado, decidido_cargo FROM matriculas WHERE id = :id LIMIT 1');
            $sel->execute([':id' => $idMat]);
            $atual = $sel->fetch(PDO::FETCH_ASSOC);

            if ($atual) {
                $estadoAtual      = $atual['estado'] ?? 'Pendente';
                $decididoPorCargo = $atual['decidido_cargo'] ?? null;

                $jaFinalizado     = in_array($estadoAtual, ['Aprovada', 'Rejeitada'], true);
                $decididoPorAdmin = ($decididoPorCargo === 'admin');

                $podeAlterar = false;
                if ($novoEstado === 'Pendente') {
                    $podeAlterar = $isAdmin;
                } elseif (!$jaFinalizado) {
                    $podeAlterar = true;
                } elseif ($isAdmin) {
                    $podeAlterar = true;
                } elseif (!$decididoPorAdmin) {
                    $podeAlterar = false;
                }

                if (!$podeAlterar) {
                    header('Location: gestao.php?msg=bloqueado');
                    exit;
                }

                $upd = $pdo->prepare(
                    'UPDATE matriculas
                     SET estado = :estado, decidido_por = :uid, decidido_cargo = :cargo, decidido_em = NOW()
                     WHERE id = :id'
                );
                $upd->execute([
                    ':estado' => $novoEstado,
                    ':uid'    => $gestorId,
                    ':cargo'  => $cargoAtual,
                    ':id'     => $idMat,
                ]);
            }
        }
        header('Location: gestao.php?msg=matricula_ok');
        exit;
    }

    // 2. Comunicados
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $acao === 'novo_comunicado') {
        $categoria = trim($_POST['categoria'] ?? '');
        $titulo    = trim($_POST['titulo'] ?? '');
        $conteudo  = trim($_POST['conteudo'] ?? '');
        if ($categoria !== '' && $titulo !== '' && $conteudo !== '') {
            $ins = $pdo->prepare('INSERT INTO comunicados (categoria, titulo, conteudo) VALUES (:cat, :tit, :cont)');
            $ins->execute([':cat' => $categoria, ':tit' => $titulo, ':cont' => $conteudo]);
        }
        header('Location: gestao.php?msg=criado');
        exit;
    }
    if (isset($_GET['apagar'])) {
        $idApagar = (int) $_GET['apagar'];
        if ($idApagar > 0) {
            $pdo->prepare('DELETE FROM comunicados WHERE id = :id')->execute([':id' => $idApagar]);
        }
        header('Location: gestao.php?msg=apagado');
        exit;
    }

    // 3. Professores
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $acao === 'novo_professor') {
        $nome = trim($_POST['nome_prof'] ?? '');
        $disc = trim($_POST['disciplina'] ?? '');
        if ($nome !== '' && $disc !== '') {
            $pdo->prepare('INSERT INTO professores (nome, disciplina, classes, telefone, email) VALUES (:n, :d, :c, :t, :e)')
                ->execute([
                    ':n' => $nome,
                    ':d' => $disc,
                    ':c' => trim($_POST['classes'] ?? ''),
                    ':t' => trim($_POST['telefone_prof'] ?? ''),
                    ':e' => trim($_POST['email_prof'] ?? ''),
                ]);
        }
        header('Location: gestao.php?msg=prof_criado');
        exit;
    }
    if (isset($_GET['apagar_prof'])) {
        $idProf = (int) $_GET['apagar_prof'];
        if ($idProf > 0) {
            $pdo->prepare('DELETE FROM professores WHERE id = :id')->execute([':id' => $idProf]);
        }
        header('Location: gestao.php?msg=prof_apagado');
        exit;
    }

    // 4. Melhores alunos
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $acao === 'novo_melhor_aluno') {
        $nome   = trim($_POST['nome_melhor'] ?? '');
        $classe = trim($_POST['classe_melhor'] ?? '');
        $ano    = trim($_POST['ano_letivo'] ?? '');
        $media  = trim($_POST['media'] ?? '');
        if ($nome !== '' && $classe !== '' && $ano !== '' && $media !== '') {
            $pdo->prepare('INSERT INTO melhores_alunos (nome_aluno, classe, ano_letivo, media, posicao, descricao) VALUES (:n, :c, :a, :m, :p, :d)')
                ->execute([
                    ':n' => $nome,
                    ':c' => $classe,
                    ':a' => $ano,
                    ':m' => $media,
                    ':p' => trim($_POST['posicao'] ?? '1.º Lugar'),
                    ':d' => trim($_POST['descricao_melhor'] ?? ''),
                ]);
        }
        header('Location: gestao.php?msg=aluno_criado');
        exit;
    }
    if (isset($_GET['apagar_aluno'])) {
        $idAluno = (int) $_GET['apagar_aluno'];
        if ($idAluno > 0) {
            $pdo->prepare('DELETE FROM melhores_alunos WHERE id = :id')->execute([':id' => $idAluno]);
        }
        header('Location: gestao.php?msg=aluno_apagado');
        exit;
    }

    // 5. Semi-gestores (apenas admin)
    if ($isAdmin && $_SERVER['REQUEST_METHOD'] === 'POST' && $acao === 'novo_gestor') {
        $nomeG    = trim($_POST['nome_gestor'] ?? '');
        $usuarioG = trim($_POST['usuario_gestor'] ?? '');
        $senhaG   = $_POST['senha_gestor'] ?? '';
        if ($nomeG !== '' && $usuarioG !== '' && strlen($senhaG) >= 6) {
            $check = $pdo->prepare('SELECT COUNT(*) FROM utilizadores WHERE usuario = :u');
            $check->execute([':u' => $usuarioG]);
            if ((int) $check->fetchColumn() > 0) {
                $msgErro = 'Já existe um utilizador com esse login.';
            } else {
                $pdo->prepare('INSERT INTO utilizadores (usuario, senha, nome, cargo, ativo) VALUES (:u, :s, :n, "secretaria", 1)')
                    ->execute([
                        ':u' => $usuarioG,
                        ':s' => password_hash($senhaG, PASSWORD_DEFAULT),
                        ':n' => $nomeG,
                    ]);
                header('Location: gestao.php?msg=gestor_criado');
                exit;
            }
        }
    }
    if ($isAdmin && isset($_GET['apagar_gestor'])) {
        $idG = (int) $_GET['apagar_gestor'];
        if ($idG > 0 && $idG !== $gestorId) {
            $pdo->prepare('DELETE FROM utilizadores WHERE id = :id AND cargo = "secretaria"')->execute([':id' => $idG]);
        }
        header('Location: gestao.php?msg=gestor_apagado');
        exit;
    }

    $comunicados = $pdo->query('SELECT * FROM comunicados ORDER BY criado_em DESC, id DESC')->fetchAll();
    $matriculas  = $pdo->query(
        'SELECT m.*, u.nome AS decidido_nome
         FROM matriculas m
         LEFT JOIN utilizadores u ON u.id = m.decidido_por
         ORDER BY m.criado_em DESC, m.id DESC'
    )->fetchAll();
    $professores    = $pdo->query('SELECT * FROM professores ORDER BY nome ASC')->fetchAll();
    $melhoresAlunos = $pdo->query('SELECT * FROM melhores_alunos ORDER BY ano_letivo DESC, id DESC')->fetchAll();
    if ($isAdmin) {
        $utilizadores = $pdo->query('SELECT id, usuario, nome, cargo, ativo FROM utilizadores ORDER BY cargo ASC, id ASC')->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel de Gestão — Escola Nova Esperança</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <div class="top-bar">
    <div class="container top-bar-inner">
      <div class="contact-info"><span>Área Administrativa — Acesso Restrito</span></div>
      <div class="top-actions"><a href="index.php" class="btn btn-sm btn-accent">Voltar ao Site Público</a></div>
    </div>
  </div>

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="brand">
        <img src="images/logo-escola.png" alt="Logótipo Escola Nova Esperança" class="brand-logo">
        <div class="brand-text">
          <span class="brand-name">Escola Nova Esperança</span>
          <span class="brand-sub">Painel Administrativo</span>
        </div>
      </a>
      <?php if ($autenticado): ?>
        <div class="admin-header-user">
          <span class="admin-user-label">
            <strong><?= htmlspecialchars($gestorNome) ?></strong>
            (<?= $isAdmin ? 'Administrador' : 'Semi-Gestor' ?>)
          </span>
          <a href="gestao.php?sair=1" class="btn btn-sm btn-outline">Terminar Sessão</a>
        </div>
      <?php endif; ?>
    </div>
  </header>

  <main>
    <?php if (!$autenticado): ?>
      <section class="section">
        <div class="container login-wrap">
          <div class="form-card login-card">
            <span class="tag">Acesso Exclusivo</span>
            <h2>Iniciar Sessão</h2>
            <?php if ($erroLogin !== ''): ?>
              <p class="feedback-box feedback-erro"><?= htmlspecialchars($erroLogin) ?></p>
            <?php endif; ?>
            <form method="POST" class="mt-4">
              <input type="hidden" name="acao" value="login">
              <div class="form-group">
                <label for="usuario">Utilizador</label>
                <input type="text" id="usuario" name="usuario" required autocomplete="username">
              </div>
              <div class="form-group mt-4">
                <label for="senha">Palavra-passe</label>
                <input type="password" id="senha" name="senha" required autocomplete="current-password">
              </div>
              <button type="submit" class="btn btn-primary btn-block mt-4">Entrar no Painel</button>
            </form>
          </div>
        </div>
      </section>
    <?php else: ?>
      <section class="page-banner">
        <div class="container">
          <span class="badge">Administração</span>
          <h1>Painel de Gestão Escolar</h1>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <?php if ($msgSucesso !== ''): ?>
            <p class="feedback-box feedback-sucesso admin-alert"><?= htmlspecialchars($msgSucesso) ?></p>
          <?php endif; ?>
          <?php if ($msgErro !== ''): ?>
            <p class="feedback-box feedback-erro admin-alert"><?= htmlspecialchars($msgErro) ?></p>
          <?php endif; ?>

          <div class="admin-block" id="matriculas">
            <div class="section-header left">
              <h2>Matrículas e Confirmações (<?= count($matriculas) ?>)</h2>
              <p>Decisões ficam bloqueadas após finalizadas para semi-gestores; auditoria regista quem e quando.</p>
            </div>

            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Tipo</th>
                    <th>Aluno</th>
                    <th>Classe / Anterior</th>
                    <th>Encarregado / Tel.</th>
                    <th>Documento</th>
                    <th>Estado & Auditoria</th>
                    <th>Ações</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($matriculas)): ?>
                    <tr><td colspan="7" class="table-empty">Nenhum pedido registado.</td></tr>
                  <?php else: ?>
                    <?php foreach ($matriculas as $m): ?>
                      <?php
                        $est = $m['estado'] ?? 'Pendente';
                        $classeTag = $est === 'Aprovada' ? 'tag-aprovada' : ($est === 'Rejeitada' ? 'tag-rejeitada' : 'tag-gold');
                        $jaFinalizado = in_array($est, ['Aprovada', 'Rejeitada'], true);
                        $decCargo = $m['decidido_cargo'] ?? null;
                        $decNome = $m['decidido_nome'] ?? ($decCargo ? strtoupper($decCargo) : '');
                        $decEm = !empty($m['decidido_em']) ? date('d/m/Y H:i', strtotime($m['decidido_em'])) : '';
                        $podeDecidir = !$jaFinalizado || $isAdmin;
                      ?>
                      <tr>
                        <td><strong><?= htmlspecialchars($m['tipo_pedido'] ?? 'Matrícula') ?></strong></td>
                        <td>
                          <strong><?= htmlspecialchars($m['nome_aluno']) ?></strong>
                          <div class="table-sub"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($m['criado_em']))) ?></div>
                        </td>
                        <td>
                          <?= htmlspecialchars($m['classe_pretendida']) ?>
                          <?php if (!empty($m['classe_anterior'])): ?>
                            <div class="table-sub">Anterior: <?= htmlspecialchars($m['classe_anterior']) ?></div>
                          <?php endif; ?>
                        </td>
                        <td>
                          <?= htmlspecialchars($m['encarregado']) ?>
                          <div class="table-sub"><?= htmlspecialchars($m['telefone']) ?></div>
                        </td>
                        <td>
                          <?php if (!empty($m['documento'])): ?>
                            <a href="../backend/ver_documento.php?f=<?= urlencode($m['documento']) ?>" target="_blank" class="btn btn-sm btn-outline">Ver</a>
                          <?php else: ?>
                            <span class="table-sub">—</span>
                          <?php endif; ?>
                        </td>
                        <td>
                          <span class="tag <?= $classeTag ?> table-tag"><?= htmlspecialchars($est) ?></span>
                          <?php if ($decNome !== '' || $decEm !== ''): ?>
                            <div class="table-sub">
                              Por <?= htmlspecialchars($decNome) ?> (<?= htmlspecialchars($decCargo ?? '') ?>)
                              <?php if ($decEm !== ''): ?>em <?= htmlspecialchars($decEm) ?><?php endif; ?>
                            </div>
                          <?php endif; ?>
                        </td>
                        <td>
                          <form method="POST" style="display:flex; gap:0.35rem; flex-wrap:wrap;">
                            <input type="hidden" name="acao" value="estado_matricula">
                            <input type="hidden" name="id_matricula" value="<?= (int) $m['id'] ?>">
                            <button type="submit" name="estado" value="Aprovada" class="btn btn-sm btn-primary" <?= $podeDecidir ? '' : 'disabled' ?>>Aceitar</button>
                            <button type="submit" name="estado" value="Rejeitada" class="btn btn-sm btn-danger" <?= $podeDecidir ? '' : 'disabled' ?>>Rejeitar</button>
                            <?php if ($isAdmin && $jaFinalizado): ?>
                              <button type="submit" name="estado" value="Pendente" class="btn btn-sm btn-outline">Reabrir</button>
                            <?php endif; ?>
                          </form>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>

          <div class="admin-block" id="professores">
            <div class="section-header left"><h2>Corpo Docente — Professores (<?= count($professores) ?>)</h2></div>
            <form method="POST" class="form-card" style="margin-bottom:1.5rem;">
              <input type="hidden" name="acao" value="novo_professor">
              <div class="form-grid">
                <div class="form-group"><label for="nome_prof">Nome completo *</label><input type="text" id="nome_prof" name="nome_prof" required></div>
                <div class="form-group"><label for="disciplina">Disciplina *</label><input type="text" id="disciplina" name="disciplina" required></div>
                <div class="form-group"><label for="classes">Classes</label><input type="text" id="classes" name="classes"></div>
                <div class="form-group"><label for="telefone_prof">Telefone</label><input type="text" id="telefone_prof" name="telefone_prof"></div>
                <div class="form-group form-full"><label for="email_prof">Email</label><input type="email" id="email_prof" name="email_prof"></div>
              </div>
              <div class="form-actions"><button type="submit" class="btn btn-primary">Adicionar Professor</button></div>
            </form>
            <div class="table-wrap">
              <table class="data-table">
                <thead><tr><th>Nome</th><th>Disciplina</th><th>Classes</th><th>Contacto</th><th>Ação</th></tr></thead>
                <tbody>
                  <?php if (empty($professores)): ?>
                    <tr><td colspan="5" class="table-empty">Nenhum professor registado.</td></tr>
                  <?php else: ?>
                    <?php foreach ($professores as $p): ?>
                      <tr>
                        <td><strong><?= htmlspecialchars($p['nome']) ?></strong></td>
                        <td><?= htmlspecialchars($p['disciplina']) ?></td>
                        <td><?= htmlspecialchars($p['classes']) ?></td>
                        <td><?= htmlspecialchars($p['telefone']) ?></td>
                        <td><a href="gestao.php?apagar_prof=<?= (int) $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Remover este professor?');">Remover</a></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>

          <div class="admin-block" id="melhores-alunos">
            <div class="section-header left"><h2>Divulgar Melhor Aluno</h2></div>
            <form method="POST" class="form-card" style="margin-bottom:1.5rem;">
              <input type="hidden" name="acao" value="novo_melhor_aluno">
              <div class="form-grid">
                <div class="form-group"><label for="nome_melhor">Nome *</label><input type="text" id="nome_melhor" name="nome_melhor" required></div>
                <div class="form-group"><label for="classe_melhor">Classe *</label><input type="text" id="classe_melhor" name="classe_melhor" required></div>
                <div class="form-group"><label for="ano_letivo">Ano letivo *</label><input type="text" id="ano_letivo" name="ano_letivo" required></div>
                <div class="form-group"><label for="media">Média *</label><input type="text" id="media" name="media" required></div>
                <div class="form-group"><label for="posicao">Posição</label><input type="text" id="posicao" name="posicao" value="1.º Lugar"></div>
                <div class="form-group form-full"><label for="descricao_melhor">Descrição</label><textarea id="descricao_melhor" name="descricao_melhor" rows="3"></textarea></div>
              </div>
              <div class="form-actions"><button type="submit" class="btn btn-primary">Divulgar no Site</button></div>
            </form>
            <div class="grid-3">
              <?php foreach ($melhoresAlunos as $a): ?>
                <article class="card highlight-card">
                  <div class="card-body admin-notice-card">
                    <div>
                      <div class="student-badge"><?= htmlspecialchars($a['posicao']) ?> · <?= htmlspecialchars($a['ano_letivo']) ?></div>
                      <span class="tag tag-gold"><?= htmlspecialchars($a['classe']) ?> · Média <?= htmlspecialchars($a['media']) ?></span>
                      <h3><?= htmlspecialchars($a['nome_aluno']) ?></h3>
                      <p><?= nl2br(htmlspecialchars($a['descricao'])) ?></p>
                    </div>
                    <div class="admin-notice-footer">
                      <a href="gestao.php?apagar_aluno=<?= (int) $a['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Remover?');">Remover</a>
                    </div>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="admin-block" id="comunicados">
            <div class="section-header left"><h2>Publicar Novo Comunicado</h2></div>
            <form method="POST" class="form-card" style="margin-bottom:1.5rem;">
              <input type="hidden" name="acao" value="novo_comunicado">
              <div class="form-grid">
                <div class="form-group">
                  <label for="categoria">Categoria *</label>
                  <select id="categoria" name="categoria" required>
                    <option value="Matrículas">Matrículas</option>
                    <option value="Pedagógico">Pedagógico</option>
                    <option value="Secretaria">Secretaria</option>
                  </select>
                </div>
                <div class="form-group"><label for="titulo">Título *</label><input type="text" id="titulo" name="titulo" required></div>
                <div class="form-group form-full"><label for="conteudo">Conteúdo *</label><textarea id="conteudo" name="conteudo" rows="4" required></textarea></div>
              </div>
              <div class="form-actions"><button type="submit" class="btn btn-primary">Publicar Comunicado</button></div>
            </form>
            <div class="grid-2">
              <?php foreach ($comunicados as $c): ?>
                <article class="card">
                  <div class="card-body admin-notice-card">
                    <div>
                      <span class="tag"><?= htmlspecialchars($c['categoria']) ?></span>
                      <h3><?= htmlspecialchars($c['titulo']) ?></h3>
                      <p><?= nl2br(htmlspecialchars($c['conteudo'])) ?></p>
                    </div>
                    <div class="admin-notice-footer">
                      <a href="gestao.php?apagar=<?= (int) $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apagar?');">Apagar</a>
                    </div>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </div>

          <?php if ($isAdmin): ?>
            <div class="admin-block" id="gestores">
              <div class="section-header left"><h2>Equipa de Gestão — Criar Semi-Gestores</h2></div>
              <form method="POST" class="form-card" style="margin-bottom:1.5rem;">
                <input type="hidden" name="acao" value="novo_gestor">
                <div class="form-grid">
                  <div class="form-group"><label for="nome_gestor">Nome completo *</label><input type="text" id="nome_gestor" name="nome_gestor" required></div>
                  <div class="form-group"><label for="usuario_gestor">Utilizador de login *</label><input type="text" id="usuario_gestor" name="usuario_gestor" required></div>
                  <div class="form-group form-full"><label for="senha_gestor">Palavra-passe inicial *</label><input type="password" id="senha_gestor" name="senha_gestor" required minlength="6"></div>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-primary">Criar Semi-Gestor</button></div>
              </form>
              <div class="table-wrap">
                <table class="data-table">
                  <thead><tr><th>Nome</th><th>Utilizador</th><th>Cargo</th><th>Ação</th></tr></thead>
                  <tbody>
                    <?php foreach ($utilizadores as $u): ?>
                      <tr>
                        <td><strong><?= htmlspecialchars($u['nome']) ?></strong></td>
                        <td><?= htmlspecialchars($u['usuario']) ?></td>
                        <td><span class="tag <?= $u['cargo'] === 'admin' ? 'tag-gold' : '' ?> table-tag"><?= $u['cargo'] === 'admin' ? 'Administrador' : 'Semi-Gestor' ?></span></td>
                        <td>
                          <?php if ($u['cargo'] === 'secretaria'): ?>
                            <a href="gestao.php?apagar_gestor=<?= (int) $u['id'] ?>" class="btn btn-sm btn-danger">Remover</a>
                          <?php else: ?>
                            <span class="table-sub">Conta principal</span>
                          <?php endif; ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </section>
    <?php endif; ?>
  </main>

  <footer class="site-footer">
    <div class="container footer-bottom"><p>© <span id="anoAtual">2026</span> Escola Nova Esperança.</p></div>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>