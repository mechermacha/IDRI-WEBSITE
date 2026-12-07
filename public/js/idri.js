// Left menu drawer: opens from the Menu button, closes with Esc, the scrim or a link.
(function () {
  var button = document.getElementById('menu-open');
  var closeButton = document.getElementById('menu-close');
  var drawer = document.getElementById('drawer');
  var scrim = document.getElementById('scrim');
  if (!button || !drawer || !scrim) return;

  function open() {
    drawer.classList.add('open');
    scrim.hidden = false;
    button.setAttribute('aria-expanded', 'true');
    closeButton.focus();
  }

  function close() {
    drawer.classList.remove('open');
    scrim.hidden = true;
    button.setAttribute('aria-expanded', 'false');
    button.focus();
  }

  button.addEventListener('click', open);
  closeButton.addEventListener('click', close);
  scrim.addEventListener('click', close);
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && drawer.classList.contains('open')) close();
  });
  drawer.addEventListener('click', function (e) {
    if (e.target.closest('a')) close();
  });
})();
