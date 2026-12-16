document.addEventListener('DOMContentLoaded', async () => {
  const lista = document.getElementById('listaComunicados');
  const pesquisa = document.getElementById('pesquisaComunicado');
  const categoria = document.getElementById('filtroCategoria');

  if (!lista) return;

  function filtrar() {
    const termo = (pesquisa?.value || '').toLowerCase().trim();
    const cat = categoria?.value || 'todos';
    const cartoes = lista.querySelectorAll('.card');

    cartoes.forEach((cartao) => {
      const texto = cartao.textContent.toLowerCase();
      const catCard = cartao.dataset.categoria || '';
      const bateTexto = !termo || texto.includes(termo);
      const bateCat = cat === 'todos' || catCard === cat;
      cartao.style.display = bateTexto && bateCat ? '' : 'none';
    });
  }

  pesquisa?.addEventListener('input', filtrar);
  categoria?.addEventListener('change', filtrar);

  // Tenta carregar comunicados adicionais da API quando o backend estiver ativo
  try {
    const res = await fetch('/api/publicacoes?tipo=comunicado');
    if (!res.ok) return;
    const itens = await res.json();
    if (!Array.isArray(itens) || itens.length === 0) return;

    itens.forEach((item) => {
      const article = document.createElement('article');
      article.className = 'card';
      article.dataset.categoria = item.categoria || 'Secretaria';
      article.innerHTML = `
        <div class="card-body">
          <span class="tag">${item.categoria || 'Comunicado'}</span>
          <h3>${item.titulo}</h3>
          <p>${item.conteudo}</p>
        </div>
      `;
      lista.prepend(article);
    });
  } catch (_) {
    // Mantém os comunicados padrão se o backend ainda não estiver a correr
  }
});