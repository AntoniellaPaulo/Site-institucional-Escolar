document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('formMatricula');
  const feedback = document.getElementById('feedbackMatricula');

  if (!form || !feedback) return;

  function mostrarFeedback(mensagem, tipo) {
    feedback.hidden = false;
    feedback.textContent = mensagem;
    feedback.className = `feedback-box feedback-${tipo}`;
  }

  form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const dados = {
      nome_aluno: form.nomeAluno.value.trim(),
      data_nascimento: form.dataNascimento.value,
      encarregado: form.encarregado.value.trim(),
      telefone: form.telefone.value.trim(),
      morada: form.morada.value.trim(),
      classe_pretendida: form.classePretendida.value,
      escola_anterior: form.escolaAnterior.value.trim(),
      observacoes: form.observacoes.value.trim()
    };

    if (!dados.nome_aluno || !dados.data_nascimento || !dados.encarregado || !dados.telefone || !dados.classe_pretendida) {
      mostrarFeedback('Preencha todos os campos obrigatórios (*).', 'erro');
      return;
    }

    try {
      const resposta = await fetch('/api/matriculas', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(dados)
      });

      if (!resposta.ok) {
        throw new Error('Falha ao registar no servidor');
      }

      mostrarFeedback('Matrícula enviada com sucesso! A secretaria entrará em contacto em breve.', 'sucesso');
      form.reset();
    } catch (_) {
      // Guarda localmente enquanto o backend ainda não está ligado
      const pendentes = JSON.parse(localStorage.getItem('matriculas_pendentes') || '[]');
      pendentes.push({ ...dados, criado_em: new Date().toISOString() });
      localStorage.setItem('matriculas_pendentes', JSON.stringify(pendentes));

      mostrarFeedback(
        'Pedido validado e guardado localmente (backend ainda não conectado). Quando a API estiver ativa, será enviada ao servidor.',
        'aviso'
      );
      form.reset();
    }
  });
});