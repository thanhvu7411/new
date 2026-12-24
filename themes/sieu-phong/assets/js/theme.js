(function () {
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.nav');
  if (!toggle || !nav) {
    return;
  }
  toggle.addEventListener('click', function () {
    var open = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
})();

(function () {
  var slider = document.querySelector('[data-news-slider]');
  if (!slider) {
    return;
  }
  var track = slider.querySelector('.news-slider-track');
  var cards = track ? track.querySelectorAll('.news-card') : [];
  var prev = slider.querySelector('.news-slider-prev');
  var next = slider.querySelector('.news-slider-next');
  if (!track || !cards.length || !prev || !next) {
    return;
  }
  var page = 0;

  function perView() {
    return window.matchMedia('(max-width: 820px)').matches ? 1 : 3;
  }

  function pageCount() {
    return Math.max(1, Math.ceil(cards.length / perView()));
  }

  function render() {
    var pages = pageCount();
    if (page > pages - 1) {
      page = pages - 1;
    }
    if (page < 0) {
      page = 0;
    }
    var card = cards[0];
    var gap = parseFloat(window.getComputedStyle(track).columnGap || window.getComputedStyle(track).gap || '0') || 0;
    var step = (card.getBoundingClientRect().width + gap) * perView();
    track.style.transform = 'translateX(' + (-page * step) + 'px)';
    prev.disabled = page === 0;
    next.disabled = page >= pages - 1;
  }

  prev.addEventListener('click', function () {
    page -= 1;
    render();
  });
  next.addEventListener('click', function () {
    page += 1;
    render();
  });
  window.addEventListener('resize', render);
  render();
})();
