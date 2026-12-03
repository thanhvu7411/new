/**
 * Equalize .kjs-home-product__meta min-height to the tallest card in each row.
 */
(function () {
  'use strict';

  var SELECTOR = '.kjs-home-product__meta';

  function groupByRow(nodes) {
    var rows = [];
    var current = null;
    var lastTop = null;

    nodes.forEach(function (el) {
      var top = Math.round(el.getBoundingClientRect().top);
      if (lastTop === null || Math.abs(top - lastTop) > 2) {
        current = [];
        rows.push(current);
        lastTop = top;
      }
      current.push(el);
    });

    return rows;
  }

  function equalize(root) {
    var scope = root && root.querySelectorAll ? root : document;
    var metas = Array.prototype.slice.call(scope.querySelectorAll(SELECTOR));
    if (!metas.length) {
      return;
    }

    metas.forEach(function (el) {
      el.style.minHeight = '';
    });

    // Force layout, then match tallest per visual row.
    void document.body.offsetHeight;

    groupByRow(metas).forEach(function (row) {
      var max = 0;
      row.forEach(function (el) {
        max = Math.max(max, el.offsetHeight);
      });
      if (max > 0) {
        row.forEach(function (el) {
          el.style.minHeight = max + 'px';
        });
      }
    });
  }

  var scheduled = null;
  function schedule(root) {
    if (scheduled) {
      window.cancelAnimationFrame(scheduled);
    }
    scheduled = window.requestAnimationFrame(function () {
      scheduled = null;
      equalize(root || document);
    });
  }

  function boot() {
    schedule(document);
    window.addEventListener('resize', function () {
      schedule(document);
    });
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(function () {
        schedule(document);
      });
    }

    // Homepage product grid re-renders via JS.
    var grid = document.getElementById('product-grid');
    if (grid && typeof MutationObserver !== 'undefined') {
      var mo = new MutationObserver(function () {
        schedule(grid);
      });
      mo.observe(grid, { childList: true, subtree: true });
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
