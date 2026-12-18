<?php
session_start();
require_once __DIR__ . '/../config/conexao.php';

$erroLogin = '';
$msgSucesso = '';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'criado') {
        $msgSucesso = 'Comunicado publicado com sucesso.';
    } elseif ($_GET['msg'] === 'apagado') {
        $msgSucesso = 'Comunicado removido com sucesso.';
    }
}

// Terminar sessão
if (isset($_GET['sair'])) {
    session_unset();
    session_destroy();
    header('Location: gestao.php');
    exit;
}

// Processar login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'login') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha   = $_POST['senha'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM utilizadores WHERE usuario = :usuario LIMIT 1');
    $stmt->execute([':usuario' => $usuario]);
    $gestor = $stmt->fetch();

    if ($gestor && password_verify($senha, $gestor['senha'])) {
        session_regenerate_id(true);
        $_SESSION['gestor_id']   = $gestor['id'];
        $_SESSION['gestor_nome'] = $gestor['nome'];
        header('Location: gestao.php');
        exit;
    }

    $erroLogin = 'Utilizador ou palavra-passe incorretos.';
}

$autenticado = !empty($_SESSION['gestor_id']);
$comunicados = [];
$matriculas  = [];

if ($autenticado) {
    // Publicar novo comunicado
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'novo_comunicado') {
        $categoria = trim($_POST['categoria'] ?? '');
        $titulo    = trim($_POST['titulo'] ?? '');
        $conteudo  = trim($_POST['conteudo'] ?? '');

        if ($categoria !== '' && $titulo !== '' && $conteudo !== '') {
            $ins = $pdo->prepare('INSERT INTO comunicados (categoria, titulo, conteudo) VALUES (:cat, :tit, :cont)');
            $ins->execute([
                ':cat'  => $categoria,
                ':tit'  => $titulo,
                ':cont' => $conteudo,
            ]);
        }
        header('Location: gestao.php?msg=criado');
        exit;
    }

    // Apagar comunicado
    if (isset($_GET['apagar'])) {
        $idApagar = (int) $_GET['apagar'];
        if ($idApagar > 0) {
            $del = $pdo->prepare('DELETE FROM comunicados WHERE id = :id');
            $del->execute([':id' => $idApagar]);
        }
        header('Location: gestao.php?msg=apagado');
        exit;
    }

    $comunicados = $pdo->query('SELECT * FROM comunicados ORDER BY criado_em DESC, id DESC')->fetchAll();
    $matriculas  = $pdo->query('SELECT * FROM matriculas ORDER BY criado_em DESC, id DESC')->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel de Gestão (Acesso Restrito) — Escola Nova Esperança</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <div class="top-bar">
    <div class="container top-bar-inner">
      <div class="contact-info">
        <span>Área Administrativa — Acesso Restrito</span>
      </div>
      <div class="top-actions">
        <a href="index.php" class="btn btn-sm btn-accent">Voltar ao Site Público</a>
      </div>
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
          <span class="admin-user-label">Olá, <strong><?= htmlspecialchars($_SESSION['gestor_nome']) ?></strong></span>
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
            <p class="form-desc">Área reservada à direção e secretaria escolar.</p>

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
          <p>Publique comunicados oficiais e consulte os pedidos de matrícula recebidos online.</p>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <?php if ($msgSucesso !== ''): ?>
            <p class="feedback-box feedback-sucesso admin-alert"><?= htmlspecialchars($msgSucesso) ?></p>
          <?php endif; ?>

          <!-- Resumo rápido -->
          <div class="grid-2 admin-stats">
            <div class="stat-card">
              <span class="stat-label">Comunicados Publicados</span>
              <strong class="stat-value"><?= count($comunicados) ?></strong>
            </div>
            <div class="stat-card">
              <span class="stat-label">Matrículas Recebidas</span>
              <strong class="stat-value"><?= count($matriculas) ?></strong>
            </div>
          </div>

          <!-- Matrículas Recebidas -->
          <div class="admin-block">
            <div class="section-header left">
              <h2>Matrículas Recebidas (<?= count($matriculas) ?>)</h2>
              <p>Lista atualizada de todos os alunos inscritos através do formulário online.</p>
            </div>

            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Aluno</th>
                    <th>Classe</th>
                    <th>Encarregado</th>
                    <th>Telefone</th>
                    <th>Documento</th>
                    <th>Data de Envio</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($matriculas)): ?>
                    <tr>
                      <td colspan="7" class="table-empty">Nenhuma matrícula registada até ao momento.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($matriculas as $m): ?>
                      <tr>
                        <td><strong><?= (int) $m['id'] ?></strong></td>
                        <td>
                          <strong><?= htmlspecialchars($m['nome_aluno']) ?></strong>
                          <?php if (!empty($m['escola_anterior'])): ?>
                            <div class="table-sub">Origem: <?= htmlspecialchars($m['escola_anterior']) ?></div>
                          <?php endif; ?>
                        </td>
                        <td><span class="tag tag-gold table-tag"><?= htmlspecialchars($m['classe_pretendida']) ?></span></td>
                        <td>
                          <?= htmlspecialchars($m['encarregado']) ?>
                          <?php if (!empty($m['morada'])): ?>
                            <div class="table-sub"><?= htmlspecialchars($m['morada']) ?></div>
                          <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($m['telefone']) ?></td>
                        <td>
                          <?php if (!empty($m['documento'])): ?>
                            <a href="../uploads/<?= urlencode($m['documento']) ?>" target="_blank" class="btn btn-sm btn-outline">Ver anexo</a>
                          <?php else: ?>
                            <span class="table-sub">Sem anexo</span>
                          <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($m['criado_em']))) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Publicar Novo Comunicado -->
          <div class="admin-block">
            <div class="section-header left">
              <h2>Publicar Novo Comunicado</h2>
              <p>Os avisos publicados aqui aparecem automaticamente na página inicial e em Comunicados.</p>
            </div>

            <form method="POST" class="form-card">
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
                <div class="form-group">
                  <label for="titulo">Título *</label>
                  <input type="text" id="titulo" name="titulo" required placeholder="Ex.: Início das aulas">
                </div>
                <div class="form-group form-full">
                  <label for="conteudo">Conteúdo *</label>
                  <textarea id="conteudo" name="conteudo" rows="4" required placeholder="Escreva o aviso completo..."></textarea>
                </div>
              </div>
              <div class="form-actions">
                <button type="submit" class="btn btn-primary">Publicar Comunicado</button>
              </div>
            </form>
          </div>

          <!-- Lista de Comunicados Publicados -->
          <div class="admin-block">
            <div class="section-header left">
              <h2>Comunicados Publicados</h2>
            </div>

            <div class="grid-2">
              <?php if (empty($comunicados)): ?>
                <p class="form-desc">Nenhum comunicado publicado no momento.</p>
              <?php else: ?>
                <?php foreach ($comunicados as $c): ?>
                  <article class="card">
                    <div class="card-body admin-notice-card">
                      <div>
                        <span class="tag"><?= htmlspecialchars($c['categoria']) ?></span>
                        <h3><?= htmlspecialchars($c['titulo']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($c['conteudo'])) ?></p>
                      </div>
                      <div class="admin-notice-footer">
                        <a href="gestao.php?apagar=<?= (int) $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apagar este comunicado?');">Apagar</a>
                      </div>
                    </div>
                  </article>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>

        </div>
      </section>
    <?php endif; ?>
  </main>

  <footer class="site-footer">
    <div class="container footer-bottom">
      <p>© <span id="anoAtual">2026</span> Escola Nova Esperança — Área Administrativa.</p>
    </div>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>