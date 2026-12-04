(function () {
  'use strict';

  function init() {
    var root = document.getElementById('kjs-lightbox');
    if (!root) {
      return;
    }

    var img = root.querySelector('[data-kjs-lightbox-img]');
    var cap = root.querySelector('[data-kjs-lightbox-cap]');
    var items = [];
    var index = 0;

    function collect(fromEl) {
      var gallery = fromEl.closest('[data-kjs-lightbox-gallery]');
      var links = gallery
        ? Array.prototype.slice.call(gallery.querySelectorAll('[data-kjs-lightbox]'))
        : Array.prototype.slice.call(document.querySelectorAll('[data-kjs-lightbox]'));
      return links.map(function (a) {
        return {
          src: a.getAttribute('href'),
          alt: a.getAttribute('data-alt') || (a.querySelector('img') && a.querySelector('img').getAttribute('alt')) || ''
        };
      });
    }

    function show(i) {
      if (!items.length) {
        return;
      }
      index = (i + items.length) % items.length;
      var item = items[index];
      img.src = item.src;
      img.alt = item.alt || '';
      if (cap) {
        cap.textContent = item.alt || '';
        cap.hidden = !item.alt;
      }
      root.hidden = false;
      document.body.classList.add('kjs-lightbox-open');
    }

    function close() {
      root.hidden = true;
      document.body.classList.remove('kjs-lightbox-open');
      img.removeAttribute('src');
    }

    document.addEventListener('click', function (e) {
      var link = e.target.closest('[data-kjs-lightbox]');
      if (!link) {
        return;
      }
      e.preventDefault();
      items = collect(link);
      var start = items.findIndex(function (it) {
        return it.src === link.getAttribute('href');
      });
      show(start < 0 ? 0 : start);
    });

    root.addEventListener('click', function (e) {
      if (e.target.closest('[data-kjs-lightbox-close]')) {
        e.preventDefault();
        close();
        return;
      }
      if (e.target.closest('[data-kjs-lightbox-prev]')) {
        e.preventDefault();
        show(index - 1);
        return;
      }
      if (e.target.closest('[data-kjs-lightbox-next]')) {
        e.preventDefault();
        show(index + 1);
      }
    });

    document.addEventListener('keydown', function (e) {
      if (root.hidden) {
        return;
      }
      if (e.key === 'Escape') {
        close();
      } else if (e.key === 'ArrowLeft') {
        show(index - 1);
      } else if (e.key === 'ArrowRight') {
        show(index + 1);
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
