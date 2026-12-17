<?php
session_start();
require_once __DIR__ . '/../config/conexao.php';

// Cria utilizador inicial automaticamente se a tabela estiver vazia (admin / 123456)
$totalUsers = (int) $pdo->query('SELECT COUNT(*) FROM utilizadores')->fetchColumn();
if ($totalUsers === 0) {
    $stmtAdmin = $pdo->prepare('INSERT INTO utilizadores (usuario, senha, nome) VALUES (:u, :s, :n)');
    $stmtAdmin->execute([
        ':u' => 'admin',
        ':s' => password_hash('123456', PASSWORD_DEFAULT),
        ':n' => 'Direção Escolar',
    ]);
}

$erroLogin = '';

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
  <title>Gestão Escolar — Escola Nova Esperança</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <div class="top-bar">
    <div class="container top-bar-inner">
      <div class="contact-info">
        <span>Tel: +244 900 000 000</span>
        <span>Email: secretaria@escolanovaesperanca.ao</span>
      </div>
      <div class="top-actions">
        <a href="index.html" class="btn btn-sm btn-accent">Ver Site Público</a>
      </div>
    </div>
  </div>

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.html" class="brand">
        <img src="images/logo-escola.png" alt="Logótipo Escola Nova Esperança" class="brand-logo">
        <div class="brand-text">
          <span class="brand-name">Escola Nova Esperança</span>
          <span class="brand-sub">Pré-Escolar à 9.ª Classe</span>
        </div>
      </a>

      <button type="button" class="menu-toggle" id="menuToggle" aria-label="Abrir menu" aria-expanded="false">
        ☰
      </button>

      <nav class="main-nav" id="mainNav" aria-label="Navegação principal">
        <ul class="nav-list">
          <li><a href="index.php">Início</a></li>
          <li><a href="matriculas.html">Matrículas</a></li>
          <li><a href="comunicados.php">Comunicados</a></li>
          <li><a href="informacoes.html">Propinas e Uniforme</a></li>
          <li><a href="gestao.php" class="active">Gestão</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
   <?php if (!$autenticado): ?>
  <section class="section">
    <div class="container">
      <h2>Área de Gestão — Iniciar Sessão</h2>
      <?php if ($erroLogin !== ''): ?>
        <p class="feedback-box feedback-erro"><?= htmlspecialchars($erroLogin) ?></p>
      <?php endif; ?>
      <form method="POST" class="form-card">
        <input type="hidden" name="acao" value="login">
        <div class="form-group">
          <label for="usuario">Utilizador</label>
          <input type="text" id="usuario" name="usuario" required placeholder="admin">
        </div>
        <div class="form-group">
          <label for="senha">Palavra-passe</label>
          <input type="password" id="senha" name="senha" required placeholder="123456">
        </div>
        <button type="submit" class="btn btn-primary">Entrar</button>
      </form>
    </div>
  </section>
<?php else: ?>
  <section class="section">
    <div class="container">
      <p>Sessão iniciada: <strong><?= htmlspecialchars($_SESSION['gestor_nome']) ?></strong> — <a href="gestao.php?sair=1">Sair</a></p>

      <h3>Novo Comunicado</h3>
      <form method="POST" class="form-card">
        <input type="hidden" name="acao" value="novo_comunicado">
        <div class="form-group">
          <label for="categoria">Categoria</label>
          <select id="categoria" name="categoria" required>
            <option value="Matrículas">Matrículas</option>
            <option value="Pedagógico">Pedagógico</option>
            <option value="Secretaria">Secretaria</option>
          </select>
        </div>
        <div class="form-group">
          <label for="titulo">Título</label>
          <input type="text" id="titulo" name="titulo" required>
        </div>
        <div class="form-group">
          <label for="conteudo">Conteúdo</label>
          <textarea id="conteudo" name="conteudo" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Publicar Comunicado</button>
      </form>

      <h3>Comunicados Publicados</h3>
      <?php foreach ($comunicados as $c): ?>
        <article class="card">
          <div class="card-body">
            <span class="tag"><?= htmlspecialchars($c['categoria']) ?></span>
            <h4><?= htmlspecialchars($c['titulo']) ?></h4>
            <p><?= nl2br(htmlspecialchars($c['conteudo'])) ?></p>
            <a href="gestao.php?apagar=<?= (int) $c['id'] ?>" onclick="return confirm('Apagar este comunicado?');">Apagar</a>
          </div>
        </article>
      <?php endforeach; ?>

      <h3>Matrículas Recebidas (<?= count($matriculas) ?>)</h3>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Aluno</th>
              <th>Classe</th>
              <th>Encarregado</th>
              <th>Telefone</th>
              <th>Data</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($matriculas)): ?>
              <tr><td colspan="5">Nenhuma matrícula registada até ao momento.</td></tr>
            <?php else: ?>
              <?php foreach ($matriculas as $m): ?>
                <tr>
                  <td><?= htmlspecialchars($m['nome_aluno']) ?></td>
                  <td><?= htmlspecialchars($m['classe_pretendida']) ?></td>
                  <td><?= htmlspecialchars($m['encarregado']) ?></td>
                  <td><?= htmlspecialchars($m['telefone']) ?></td>
                  <td><?= htmlspecialchars($m['criado_em']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
<?php endif; ?>
  </main>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <h3>Escola Nova Esperança</h3>
        <p>Ensino de referência da Educação Pré-Escolar à 9.ª Classe.</p>
      </div>
      <div>
        <h4>Navegação</h4>
        <ul class="footer-links">
          <li><a href="index.html">Início</a></li>
          <li><a href="matriculas.html">Matrículas Online</a></li>
          <li><a href="comunicados.html">Comunicados</a></li>
          <li><a href="informacoes.html">Propinas e Uniforme</a></li>
          <li><a href="gestao.html">Gestão</a></li>
        </ul>
      </div>
      <div>
        <h4>Secretaria</h4>
        <p>Segunda a Sexta: 07:30 - 15:30</p>
        <p>Tel: +244 900 000 000</p>
        <p>Email: secretaria@escolanovaesperanca.ao</p>
      </div>
    </div>
    <div class="container footer-bottom">
      <p>© <span id="anoAtual">2026</span> Escola Nova Esperança. Todos os direitos reservados.</p>
    </div>
  </footer>

  <script src="js/main.js"></script>
  <script src="js/gestao.js"></script>
</body>
</html>