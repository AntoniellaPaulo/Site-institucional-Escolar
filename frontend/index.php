<?php
require_once __DIR__ . '/../config/conexao.php';

$stmt = $pdo->query('SELECT * FROM comunicados ORDER BY criado_em DESC, id DESC LIMIT 2');
$comunicadosRecentes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Escola Nova Esperança — Educação Pré-Escolar à 9.ª Classe</title>
  <link rel="stylesheet" href="css/swiper-bundle.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- Barra superior de contacto -->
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

  <!-- Cabeçalho e navegação principal -->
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
          <li><a href="comunicados.php">Comunicados</a></li>
          <li><a href="informacoes.html">Propinas e Uniforme</a></li>
          <li><a href="gestao.php" class="active">Gestão</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>

    <!-- Secção Hero dividida: 50% Apresentação + 50% Carrossel Swiper -->
    <section class="hero-split">
      <!-- Lado Esquerdo (50%): Mensagem institucional sobre imagem2.jpg -->
      <div class="hero-left" style="background-image: url('images/imagem2.jpg');">
        <div class="hero-overlay">
          <div class="hero-content">
            <span class="badge">Educação Pré-Escolar à 9.ª Classe</span>
            <h1>Educação de qualidade para construir um futuro brilhante</h1>
            <p>
              Na Escola Nova Esperança acompanhamos cada aluno desde a Educação Pré-Escolar
              até à 9.ª Classe com rigor pedagógico, valores e proximidade às famílias.
            </p>
            <div class="hero-actions">
              <a href="informacoes.html" class="btn btn-outline-light">Propinas e Uniforme</a>
              <a href="matriculas.html" class="btn btn-primary">Fazer Matrícula Online</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Lado Direito (50%): Slider Carrossel com Swiper -->
      <div class="hero-right">
        <div class="swiper heroSwiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <img src="images/imagem1.jpg" alt="Alunos da Escola Nova Esperança em sala de aula">
              <div class="carousel-caption">
                <span class="tag tag-gold">Ambiente Escolar</span>
                <p>Aprendizagem ativa e acompanhamento próximo em cada classe.</p>
              </div>
            </div>

            <div class="swiper-slide">
              <img src="images/imagem3.jpg" alt="Estudantes em atividades escolares">
              <div class="carousel-caption">
                <span class="tag tag-gold">Dedicação</span>
                <p>Formação integral desde a Iniciação até ao I Ciclo.</p>
              </div>
            </div>

            <div class="swiper-slide">
              <img src="images/uniforme01.png" alt="Modelo oficial do uniforme escolar">
              <div class="carousel-caption">
                <span class="tag tag-gold">Identidade</span>
                <p>Uniforme oficial da Escola Nova Esperança.</p>
              </div>
            </div>

            <div class="swiper-slide">
              <img src="images/uniforme02.png" alt="Alunos com uniforme da escola">
              <div class="carousel-caption">
                <span class="tag tag-gold">Comunidade</span>
                <p>Organização, disciplina e espírito de equipa.</p>
              </div>
            </div>
          </div>

      
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </section>

    <!-- Níveis de ensino -->
    <section class="section">
      <div class="container">
        <div class="section-header">
          <h2>Níveis de Ensino</h2>
          <p>Percurso escolar completo e estruturado para cada fase do desenvolvimento do estudante.</p>
        </div>

        <div class="grid-3">
          <article class="card">
            <div class="card-body">
              <span class="tag">Iniciação</span>
              <h3>Educação Pré-Escolar</h3>
              <p>Desenvolvimento motor, linguagem, socialização e criatividade num ambiente acolhedor e seguro.</p>
            </div>
          </article>

          <article class="card">
            <div class="card-body">
              <span class="tag">1.ª à 6.ª Classe</span>
              <h3>Ensino Primário</h3>
              <p>Bases sólidas em leitura, escrita, matemática, ciências e hábitos de estudo acompanhados de perto.</p>
            </div>
          </article>

          <article class="card">
            <div class="card-body">
              <span class="tag">7.ª à 9.ª Classe</span>
              <h3>I Ciclo do Ensino Secundário</h3>
              <p>Preparação académica consistente, pensamento crítico e orientação para os desafios seguintes.</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Histórico do Melhor Aluno -->
    <section class="section section-alt" id="melhor-aluno">
      <div class="container">
        <div class="section-header">
          <h2>Histórico do Melhor Aluno</h2>
          <p>Percurso e mérito dos alunos que mais se destacaram ao longo dos anos na Escola Nova Esperança.</p>
        </div>

        <div class="grid-3" id="listaMelhoresAlunos">
          <article class="card highlight-card">
            <div class="card-body">
              <div class="student-badge">1.º Lugar · 2025</div>
              <span class="tag tag-gold">9.ª Classe · Média 18,4</span>
              <h3>Ana Luísa Mendes</h3>
              <p>
                Destacou-se em Matemática e Língua Portuguesa, concluindo a 9.ª Classe com mérito
                e participação ativa nas atividades científicas da escola.
              </p>
            </div>
          </article>

          <article class="card highlight-card">
            <div class="card-body">
              <div class="student-badge">1.º Lugar · 2024</div>
              <span class="tag tag-gold">9.ª Classe · Média 17,9</span>
              <h3>Carlos Eduardo Silva</h3>
              <p>
                Percurso exemplar desde a 5.ª Classe, reconhecido pela assiduidade, disciplina
                e excelente desempenho nas avaliações finais.
              </p>
            </div>
          </article>

          <article class="card highlight-card">
            <div class="card-body">
              <div class="student-badge">1.º Lugar · 2023</div>
              <span class="tag tag-gold">6.ª Classe · Média 8</span>
              <h3>Beatriz João Neto</h3>
              <p>
                Melhor aluna do ensino primário, destacando-se pela evolução contínua em leitura,
                expressão escrita e espírito de entreajuda.
              </p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Comunicados Recentes + Destaque para Propinas e Uniforme -->
    <section class="section" id="comunicados-resumo">
      <div class="container">
        <div class="split-layout">

          <div>
            <div class="section-header left">
              <h2>Comunicados Recentes</h2>
              <p>Avisos e informações oficiais da direção para encarregados e alunos.</p>
            </div>

            <div class="notice-list" id="listaComunicadosHome">
              <?php if (empty($comunicadosRecentes)): ?>
                <p class="form-desc">Sem comunicados recentes no momento.</p>
              <?php else: ?>
                <?php foreach ($comunicadosRecentes as $c): ?>
                  <article class="notice-item">
                    <span class="notice-date"><?= htmlspecialchars($c['categoria']) ?></span>
                    <h3><?= htmlspecialchars($c['titulo']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($c['conteudo'])) ?></p>
                  </article>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
            </div>

            <div class="mt-4">
              <a href="comunicados.php" class="btn btn-outline">Ver todos os comunicados</a>
            </div>
          </div>

          <aside class="info-box">
            <img src="images/imagem1.jpg" alt="Alunos com uniforme da Escola Nova Esperança" class="info-box-img">
            <div class="info-box-content">
              <h3>Propinas e Uniforme Escolar</h3>
              <p>
                Consulte os valores mensais das propinas por classe, prazos de pagamento e
                o modelo oficial do uniforme da escola.
              </p>
              <ul class="check-list">
                <li>Tabela de propinas (Pré-Escolar à 9.ª Classe)</li>
                <li>Datas e condições de pagamento</li>
                <li>Especificações completas do uniforme</li>
              </ul>
              <a href="informacoes.html" class="btn btn-primary btn-block">Consultar Propinas e Uniforme</a>
            </div>
          </aside>

        </div>
      </div>
    </section>

  </main>

  <!-- Rodapé -->
  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <h3>Escola Nova Esperança</h3>
        <p>Ensino de referência da Educação Pré-Escolar à 9.ª Classe, formando cidadãos preparados e responsáveis.</p>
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

  <script src="js/swiper-bundle.min.js"></script>
  <script src="js/main.js"></script>
</body>
</html>