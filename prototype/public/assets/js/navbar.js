const nav = document.querySelector('nav[data-csrf]');
const burger = nav.querySelector('.navbar-burger');
burger.addEventListener('click', () => {
  const active = burger.classList.toggle('is-active');
  document.getElementById('main-menu').classList.toggle('is-active', active);
  burger.setAttribute('aria-expanded', String(active));
});
document.getElementById('logout').addEventListener('click', async () => {
  try {
    const response = await fetch(nav.dataset.base + 'api/logout.php', {method:'POST', headers:{'X-CSRF-Token':nav.dataset.csrf}});
    if (!response.ok && response.status !== 401) throw new Error('Logout failed');
    location.href = nav.dataset.base + 'index.html';
  } catch (error) { alert(error.message); }
});
