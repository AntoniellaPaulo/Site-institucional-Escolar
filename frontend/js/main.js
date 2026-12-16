document.addEventListener('DOMContentLoaded', () => {
  // Menu mobile
  const menuToggle = document.getElementById('menuToggle');
  const mainNav = document.getElementById('mainNav');

  if (menuToggle && mainNav) {
    menuToggle.addEventListener('click', () => {
      const aberto = mainNav.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', String(aberto));
    });
  }

  // Ano atual no rodapé
  const anoAtual = document.getElementById('anoAtual');
  if (anoAtual) {
    anoAtual.textContent = new Date().getFullYear();
  }

  // Slider Carrossel do Hero (50% direita com Swiper)
  if (document.querySelector('.heroSwiper') && typeof Swiper !== 'undefined') {
    new Swiper('.heroSwiper', {
      loop: true,
      autoplay: {
        delay: 4500,
        disableOnInteraction: false
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true
      },
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev'
      }
    });
  }
});