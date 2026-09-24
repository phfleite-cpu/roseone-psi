const hamb = document.querySelector('.hamb');
const menu = document.querySelector('.menu');

function closeMenu() {
  if (!menu || !hamb) return;
  menu.classList.remove('open');
  document.body.classList.remove('menu-open');
  hamb.setAttribute('aria-expanded', 'false');
  hamb.setAttribute('aria-label', 'Abrir menu');
}

if (hamb && menu) {
  hamb.addEventListener('click', () => {
    const isOpen = menu.classList.toggle('open');
    document.body.classList.toggle('menu-open', isOpen);
    hamb.setAttribute('aria-expanded', String(isOpen));
    hamb.setAttribute('aria-label', isOpen ? 'Fechar menu' : 'Abrir menu');
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeMenu();
  });
  document.addEventListener('click', event => {
    if (menu.classList.contains('open') && !menu.contains(event.target) && !hamb.contains(event.target)) closeMenu();
  });
}

document.querySelectorAll('.menu a').forEach(link => link.addEventListener('click', closeMenu));
