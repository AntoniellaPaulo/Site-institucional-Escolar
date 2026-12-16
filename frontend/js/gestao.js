document.addEventListener('DOMContentLoaded', async () => {
  const form = document.getElementById('formPublicacao');
  const feedback = document.getElementById('feedbackPublicacao');
  const corpoMatriculas = document.getElementById('tabelaMatriculasCorpo');

  function mostrarFeedback(msg, tipo) {
    if (!feedback) return;
    feedback.hidden = false;
    feedback.textContent = msg;
    feedback.className = `feedback-box feedback-${tipo}`;
  }

  async function carregarMatriculas() {
    if (!corpoMatriculas) return;

    try {
      const res = await fetch('/api/matriculas');
      if (!res.ok) throw new Error('Sem API');
      const lista = await res.json();

      if (!Array.isArray(lista) || lista.length === 0) {
        corpoMatriculas.innerHTML = '<tr><td colspan="4">Nenhuma matrícula registada no servidor ainda.</td></tr>';
        return;
      }

      corpoMatriculas.innerHTML = lista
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
    } catch (_) {
      const locais = JSON.parse(localStorage.getItem('matriculas_pendentes') || '[]');
      if (locais.length === 0) {
        corpoMatriculas.innerHTML = '<tr><td colspan="4">Nenhuma matrícula pendente localmente.</td></tr>';
        return;
      }

      corpoMatriculas.innerHTML = locais
        .map(
          (m) => `
          <tr>
            <td>${m.nome_aluno}</td>
            <td>${m.classe_pretendida}</td>
            <td>${m.encarregado}</td>
            <td>${m.telefone}</td>
          </tr>
        `
        )
        .join('');
    }
  }

  carregarMatriculas();

  if (!form) return;

  form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const payload = {
      tipo: form.tipoPublicacao.value,
      categoria: form.categoriaPublicacao.value.trim(),
      titulo: form.tituloPublicacao.value.trim(),
      conteudo: form.conteudoPublicacao.value.trim()
    };

    if (!payload.categoria || !payload.titulo || !payload.conteudo) {
      mostrarFeedback('Preencha todos os campos obrigatórios.', 'erro');
      return;
    }

    try {
      const res = await fetch('/api/publicacoes', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });

      if (!res.ok) throw new Error('Erro ao publicar');
      mostrarFeedback('Publicação guardada na base de dados com sucesso!', 'sucesso');
      form.reset();
    } catch (_) {
      const pubs = JSON.parse(localStorage.getItem('publicacoes_locais') || '[]');
      pubs.push({ ...payload, criado_em: new Date().toISOString() });
      localStorage.setItem('publicacoes_locais', JSON.stringify(pubs));
      mostrarFeedback('Publicação guardada localmente (aguardando ligação ao backend).', 'aviso');
      form.reset();
    }
  });
});