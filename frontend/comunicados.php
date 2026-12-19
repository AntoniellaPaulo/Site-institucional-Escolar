<?php
require_once __DIR__ . '/../config/conexao.php';

$stmt = $pdo->query('SELECT * FROM comunicados ORDER BY criado_em DESC, id DESC');
$comunicados = $stmt->fetchAll();

$stmtAlunos = $pdo->query('SELECT nome_aluno, tipo_pedido, classe_pretendida, estado, criado_em FROM matriculas ORDER BY criado_em DESC, id DESC');
$pedidos = $stmtAlunos->fetchAll();

$aceites   = array_values(array_filter($pedidos, fn($p) => ($p['estado'] ?? '') === 'Aprovada'));
$rejeitados = array_values(array_filter($pedidos, fn($p) => ($p['estado'] ?? '') === 'Rejeitada'));
$pendentes = array_values(array_filter($pedidos, fn($p) => ($p['estado'] ?? 'Pendente') === 'Pendente'));
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Comunicados — Escola Nova Esperança</title>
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
        <a href="matriculas.html" class="btn btn-sm btn-accent">Matrículas Online</a>
      </div>
    </div>
  </div>

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="brand">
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
          <li><a href="comunicados.php" class="active">Comunicados</a></li>
          <li><a href="informacoes.html">Propinas e Uniforme</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <section class="page-banner">
      <div class="container">
        <span class="badge">Avisos Oficiais</span>
        <h1>Comunicados e Estado das Matrículas</h1>
        <p>Acompanhe os comunicados oficiais e as listas de alunos aceites, rejeitados ou em análise.</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="filter-bar">
          <input type="search" id="pesquisaComunicado" placeholder="Pesquisar comunicado por palavra-chave...">
          <select id="filtroCategoria">
            <option value="todos">Todas as categorias</option>
            <option value="Matrículas">Matrículas</option>
            <option value="Pedagógico">Pedagógico</option>
            <option value="Secretaria">Secretaria</option>
          </select>
        </div>

        <div class="grid-2" id="listaComunicados">
          <?php if (empty($comunicados)): ?>
            <p class="form-desc">Nenhum comunicado publicado no momento.</p>
          <?php else: ?>
            <?php foreach ($comunicados as $c): ?>
              <article class="card" data-categoria="<?= htmlspecialchars($c['categoria']) ?>">
                <div class="card-body">
                  <span class="tag"><?= htmlspecialchars($c['categoria']) ?></span>
                  <h3><?= htmlspecialchars($c['titulo']) ?></h3>
                  <p><?= nl2br(htmlspecialchars($c['conteudo'])) ?></p>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section class="section section-alt" id="listas-alunos">
      <div class="container">
        <div class="section-header left">
          <span class="tag tag-gold">Secretaria</span>
          <h2>Listas de Matrículas e Confirmações</h2>
          <p>Consulta pública por estado do processo.</p>
        </div>

        <div class="grid-3">
          <div class="card">
            <div class="card-body">
              <span class="tag tag-aprovada">Aceites (<?= count($aceites) ?>)</span>
              <div class="table-wrap mt-4">
                <table class="data-table">
                  <thead>
                    <tr><th>Aluno</th><th>Tipo / Classe</th></tr>
                  </thead>
                  <tbody>
                    <?php if (empty($aceites)): ?>
                      <tr><td colspan="2" class="table-empty">Sem registos.</td></tr>
                    <?php else: ?>
                      <?php foreach ($aceites as $a): ?>
                        <tr>
                          <td><?= htmlspecialchars($a['nome_aluno']) ?></td>
                          <td><div class="table-sub"><?= htmlspecialchars($a['tipo_pedido']) ?> · <?= htmlspecialchars($a['classe_pretendida']) ?></div></td>
                        </tr>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <span class="tag tag-rejeitada">Rejeitados (<?= count($rejeitados) ?>)</span>
              <div class="table-wrap mt-4">
                <table class="data-table">
                  <thead>
                    <tr><th>Aluno</th><th>Tipo / Classe</th></tr>
                  </thead>
                  <tbody>
                    <?php if (empty($rejeitados)): ?>
                      <tr><td colspan="2" class="table-empty">Sem registos.</td></tr>
                    <?php else: ?>
                      <?php foreach ($rejeitados as $r): ?>
                        <tr>
                          <td><?= htmlspecialchars($r['nome_aluno']) ?></td>
                          <td><div class="table-sub"><?= htmlspecialchars($r['tipo_pedido']) ?> · <?= htmlspecialchars($r['classe_pretendida']) ?></div></td>
                        </tr>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <span class="tag tag-gold">Pendentes (<?= count($pendentes) ?>)</span>
              <div class="table-wrap mt-4">
                <table class="data-table">
                  <thead>
                    <tr><th>Aluno</th><th>Tipo / Classe</th></tr>
                  </thead>
                  <tbody>
                    <?php if (empty($pendentes)): ?>
                      <tr><td colspan="2" class="table-empty">Sem registos.</td></tr>
                    <?php else: ?>
                      <?php foreach ($pendentes as $p): ?>
                        <tr>
                          <td><?= htmlspecialchars($p['nome_aluno']) ?></td>
                          <td><div class="table-sub"><?= htmlspecialchars($p['tipo_pedido']) ?> · <?= htmlspecialchars($p['classe_pretendida']) ?></div></td>
                        </tr>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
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
          <li><a href="index.php">Início</a></li>
          <li><a href="matriculas.html">Matrículas Online</a></li>
          <li><a href="comunicados.php">Comunicados</a></li>
          <li><a href="informacoes.html">Propinas e Uniforme</a></li>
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
</body>
</html>