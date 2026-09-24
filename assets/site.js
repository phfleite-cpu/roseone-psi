// Splash com logo + slogan aparece só no primeiro acesso do visitante
(function () {
  var splash = document.getElementById('splash');
  if (!splash) return;
  var seen = false;
  try { seen = localStorage.getItem('roseonepsi_splash_seen') === '1'; } catch (e) {}
  if (seen) {
    splash.remove();
    return;
  }
  document.body.classList.add('splash-active');
  function close() {
    splash.classList.add('splash-out');
    document.body.classList.remove('splash-active');
    try { localStorage.setItem('roseonepsi_splash_seen', '1'); } catch (e) {}
    setTimeout(function () { splash.remove(); }, 500);
  }
  splash.addEventListener('click', close);
  setTimeout(close, 3200);
})();
