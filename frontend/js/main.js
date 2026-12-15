document.addEventListener('DOMContentLoaded', () => {
  const menuToggle = document.getElementById('menuToggle');
  const mainNav = document.getElementById('mainNav');
  const anoAtual = document.getElementById('anoAtual');

  if (anoAtual) {
    anoAtual.textContent = new Date().getFullYear();
  }

  if (menuToggle && mainNav) {
    menuToggle.addEventListener('click', () => {
      const aberto = mainNav.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', String(aberto));
    });
  }
});