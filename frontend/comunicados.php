<?php
require_once __DIR__ . '/../config/conexao.php';

$stmt = $pdo->query('SELECT * FROM comunicados ORDER BY criado_em DESC, id DESC');
$comunicados = $stmt->fetchAll();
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
    <section class="page-banner">
      <div class="container">
        <span class="badge">Avisos Oficiais</span>
        <h1>Comunicados e Informações</h1>
        <p>Acompanhe os comunicados, calendário escolar e orientações da Escola Nova Esperança.</p>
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
  
</body>
</html>