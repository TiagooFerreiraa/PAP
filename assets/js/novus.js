// NovusStore — camada leve de interatividade
(function () {
  // Menus suspensos
  document.addEventListener('click', function (e) {
    var trigger = e.target.closest('[data-ns-menu]');
    var openMenu = document.querySelector('.ns-menu.is-open');
    if (trigger) {
      var menu = trigger.closest('.ns-menu');
      if (openMenu && openMenu !== menu) openMenu.classList.remove('is-open');
      menu.classList.toggle('is-open');
      e.preventDefault();
      return;
    }
    if (openMenu && !e.target.closest('.ns-menu__panel')) openMenu.classList.remove('is-open');
  });

  // Navegação móvel
  var toggle = document.querySelector('[data-ns-mobile-toggle]');
  var mobile = document.querySelector('[data-ns-mobile]');
  if (toggle && mobile) {
    toggle.addEventListener('click', function () { mobile.classList.toggle('is-open'); });
  }

  // Revelar ao descer
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    document.querySelectorAll('.ns-reveal').forEach(function (el) { io.observe(el); });
  } else {
    document.querySelectorAll('.ns-reveal').forEach(function (el) { el.classList.add('is-in'); });
  }
})();
