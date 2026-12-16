document.addEventListener('DOMContentLoaded', () => {
  const loginSection = document.getElementById('loginGestorSection');
  const painelSection = document.getElementById('painelGestorSection');
  const formLogin = document.getElementById('formLoginGestor');
  const feedbackLogin = document.getElementById('feedbackLogin');
  const btnSair = document.getElementById('btnSairGestor');

  const formPub = document.getElementById('formPublicacao');
  const feedbackPub = document.getElementById('feedbackPublicacao');
  const listaComunicados = document.getElementById('listaComunicadosGestao');
  const corpoMatriculas = document.getElementById('tabelaMatriculasCorpo');

  const CHAVE_AUTH = 'gestor_autenticado_ene';
  const CHAVE_COMUNICADOS = 'comunicados_gestao_ene';

  const comunicadosIniciais = [
    {
      id: 'c1',
      tipo: 'comunicado',
      categoria: 'Matrículas',
      titulo: 'Abertura das Matrículas — Pré-Escolar à 9.ª Classe',
      conteudo: 'O processo de inscrição e renovação de matrícula já está disponível na secretaria escolar.'
    },
    {
      id: 'c2',
      tipo: 'comunicado',
      categoria: 'Pedagógico',
      titulo: 'Reunião de Encarregados de Educação',
      conteudo: 'Convocatória para apresentação do plano de aulas, critérios de avaliação e acompanhamento do aluno.'
    }
  ];

  function mostrarFeedback(el, msg, tipo) {
    if (!el) return;
    el.hidden = false;
    el.textContent = msg;
    el.className = `feedback-box feedback-${tipo}`;
  }

  function atualizarVisibilidadeSessao() {
    const autenticado = sessionStorage.getItem(CHAVE_AUTH) === '1';
    if (loginSection) loginSection.hidden = autenticado;
    if (painelSection) painelSection.hidden = !autenticado;

    if (autenticado) {
      renderComunicados();
      carregarMatriculas();
    }
  }

  function obterComunicados() {
    const salvos = localStorage.getItem(CHAVE_COMUNICADOS);
    if (!salvos) {
      localStorage.setItem(CHAVE_COMUNICADOS, JSON.stringify(comunicadosIniciais));
      return [...comunicadosIniciais];
    }
    try {
      return JSON.parse(salvos);
    } catch (_) {
      return [...comunicadosIniciais];
    }
  }

  function salvarComunicados(itens) {
    localStorage.setItem(CHAVE_COMUNICADOS, JSON.stringify(itens));
  }

  function renderComunicados() {
    if (!listaComunicados) return;
    const itens = obterComunicados().filter((item) => item.tipo === 'comunicado');

    if (itens.length === 0) {
      listaComunicados.innerHTML = '<p class="form-desc">Nenhum comunicado criado no momento.</p>';
      return;
    }

    listaComunicados.innerHTML = itens
      .map(
        (item) => `
        <article class="card" data-id="${item.id}">
          <div class="card-body">
            <span class="tag">${item.categoria}</span>
            <h3>${item.titulo}</h3>
            <p>${item.conteudo}</p>
            <div class="form-actions">
              <button type="button" class="btn btn-sm btn-outline btn-apagar-comunicado" data-id="${item.id}">
                Apagar Comunicado
              </button>
            </div>
          </div>
        </article>
      `
      )
      .join('');
  }

  function carregarMatriculas() {
    if (!corpoMatriculas) return;
    const locais = JSON.parse(localStorage.getItem('matriculas_pendentes') || '[]');
    if (locais.length === 0) {
      corpoMatriculas.innerHTML = '<tr><td colspan="4">Nenhuma matrícula registada até ao momento.</td></tr>';
      return;
    }

    corpoMatriculas.innerHTML = locais
      .map(
        (m) => `
        <tr>
          <td>${m.nome_aluno || '-'}</td>
          <td>${m.classe_pretendida || '-'}</td>
          <td>${m.encarregado || '-'}</td>
          <td>${m.telefone || '-'}</td>
        </tr>
      `
      )
      .join('');
  }

  // Login temporário de frontend (teste: gestor / 1234) — no PHP será substituído por sessão real
  formLogin?.addEventListener('submit', (e) => {
    e.preventDefault();
    const user = formLogin.usuarioGestor.value.trim();
    const pass = formLogin.senhaGestor.value.trim();

    if (user === 'gestor' && pass === '1234') {
      sessionStorage.setItem(CHAVE_AUTH, '1');
      if (feedbackLogin) feedbackLogin.hidden = true;
      atualizarVisibilidadeSessao();
    } else {
      mostrarFeedback(feedbackLogin, 'Credenciais inválidas. Para teste local use: gestor / 1234.', 'erro');
    }
  });

  btnSair?.addEventListener('click', () => {
    sessionStorage.removeItem(CHAVE_AUTH);
    formLogin?.reset();
    atualizarVisibilidadeSessao();
  });

  // Criar publicação
  formPub?.addEventListener('submit', (e) => {
    e.preventDefault();
    const payload = {
      id: String(Date.now()),
      tipo: formPub.tipoPublicacao.value,
      categoria: formPub.categoriaPublicacao.value.trim(),
      titulo: formPub.tituloPublicacao.value.trim(),
      conteudo: formPub.conteudoPublicacao.value.trim()
    };

    if (!payload.categoria || !payload.titulo || !payload.conteudo) {
      mostrarFeedback(feedbackPub, 'Preencha todos os campos obrigatórios.', 'erro');
      return;
    }

    const itens = obterComunicados();
    itens.unshift(payload);
    salvarComunicados(itens);
    renderComunicados();

    mostrarFeedback(feedbackPub, 'Publicação criada com sucesso!', 'sucesso');
    formPub.reset();
  });

  // Apagar comunicado
  listaComunicados?.addEventListener('click', (e) => {
    const botao = e.target.closest('.btn-apagar-comunicado');
    if (!botao) return;

    const id = botao.dataset.id;
    const confirmar = confirm('Tem a certeza de que pretende apagar este comunicado?');
    if (!confirmar) return;

    const atualizados = obterComunicados().filter((item) => item.id !== id);
    salvarComunicados(atualizados);
    renderComunicados();
  });

  atualizarVisibilidadeSessao();
});