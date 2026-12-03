/**
 * Equalize .kjs-home-product__meta height to the tallest block on the page.
 */
(function () {
  'use strict';

  var SELECTOR = '.kjs-home-product__meta';

  function isVisible(el) {
    return !!(el.offsetWidth || el.offsetHeight || el.getClientRects().length);
  }

  function equalize() {
    var metas = Array.prototype.slice.call(document.querySelectorAll(SELECTOR)).filter(isVisible);
    if (!metas.length) {
      return;
    }

    metas.forEach(function (el) {
      el.style.height = '';
      el.style.minHeight = '';
      el.style.maxHeight = '';
    });

    // Force layout, then match the single tallest meta on the page.
    void document.body.offsetHeight;

    var max = 0;
    metas.forEach(function (el) {
      max = Math.max(max, el.offsetHeight);
    });

    if (max > 0) {
      metas.forEach(function (el) {
        el.style.height = max + 'px';
      });
    }
  }

  var scheduled = null;
  function schedule() {
    if (scheduled) {
      window.cancelAnimationFrame(scheduled);
    }
    scheduled = window.requestAnimationFrame(function () {
      scheduled = null;
      equalize();
    });
  }

  function boot() {
    schedule();
    window.addEventListener('resize', schedule);
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(schedule);
    }

    // Homepage product grid re-renders via JS.
    var grid = document.getElementById('product-grid');
    if (grid && typeof MutationObserver !== 'undefined') {
      var mo = new MutationObserver(schedule);
      mo.observe(grid, { childList: true, subtree: true });
    }

    // Shop / related product lists may hydrate after first paint.
    if (typeof MutationObserver !== 'undefined') {
      var shopMo = new MutationObserver(function (mutations) {
        for (var i = 0; i < mutations.length; i++) {
          var nodes = mutations[i].addedNodes;
          for (var j = 0; j < nodes.length; j++) {
            var node = nodes[j];
            if (!(node instanceof Element)) {
              continue;
            }
            if (node.matches && (node.matches(SELECTOR) || node.querySelector(SELECTOR))) {
              schedule();
              return;
            }
          }
        }
      });
      shopMo.observe(document.body, { childList: true, subtree: true });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }

  window.kjs = window.kjs || {};
  window.kjs.equalizeProductCardMeta = schedule;
})();
