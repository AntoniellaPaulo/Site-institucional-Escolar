document.addEventListener('DOMContentLoaded', async () => {
  const corpoTabela = document.getElementById('tabelaPropinasCorpo');
  if (!corpoTabela) return;

  try {
    const res = await fetch('/api/publicacoes?tipo=propina');
    if (!res.ok) return;
    const itens = await res.json();
    if (!Array.isArray(itens) || itens.length === 0) return;

    corpoTabela.innerHTML = itens
      .map(
        (item) => `
        <tr>
          <td>${item.titulo || 'Nível'}</td>
          <td>${item.categoria || '-'}</td>
          <td>${item.valor || item.conteudo || '-'}</td>
          <td>${item.observacao || 'Conforme regulamento escolar'}</td>
        </tr>
      `
      )
      .join('');
  } catch (_) {
    // Mantém os valores de referência na tabela
  }
});